<?php

namespace FacturaScripts\Plugins\Automatio\Lib;

use FacturaScripts\Core\Tools;
use FacturaScripts\Core\Where;
use FacturaScripts\Dinamic\Lib\AssetManager;
use FacturaScripts\Plugins\Automatio\Lib\Automatio\Desk;
use FacturaScripts\Plugins\Automatio\Model\AutomatioAnswer;

/**
 * The tab "Automatio" of a customer or a supplier.
 */
class Tab
{
    public const ACTION = 'automatio';
    public const VIEW = 'AutomatioTab';

    /**
     * Answers one call of the panel. The panel calls again every few seconds, so no call waits for a task.
     */
    public static function answer(bool $allowed, string $nick, string $model, string $code, array $input): array
    {
        if (!$allowed || $code === '') {
            return ['ok' => false, 'again' => false, 'message' => Tools::trans('automatio-not-allowed')];
        }
        // Other pages of this person must not wait for the answer.
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        if (($input['do'] ?? '') === 'delete') {
            return self::delete($model, $code, (int)($input['id'] ?? 0));
        }

        $save = static fn(string $title, string $html, string $markdown): array => self::save($nick, $model, $code, $title, $markdown);
        $desk = new Desk(Settings::client(), Settings::key(), $nick . '|' . $model . '|' . $code, $save);
        $result = $desk->handle($input);
        if (!empty($result['message'])) {
            $result['message'] = Messages::translate($result['message']);
        }
        return $result;
    }

    public static function assets(): void
    {
        $route = Tools::config('route');
        AssetManager::addCss($route . '/Dinamic/Assets/CSS/AutomatioDesk.css?v=1');
        AssetManager::addJs($route . '/Dinamic/Assets/JS/AutomatioDesk.js?v=1');
        AssetManager::addJs($route . '/Dinamic/Assets/JS/AutomatioTab.js?v=1');
    }

    public static function data($subject, bool $allowed): array
    {
        $labels = [];
        foreach (['research', 'draft', 'check', 'read', 'researchHint', 'draftHint', 'checkHint', 'readHint', 'start', 'working', 'starting',
            'reading', 'lost', 'again', 'copy', 'copied', 'save', 'saving', 'open', 'fresh', 'credits', 'note'] as $name) {
            $labels[$name] = Tools::trans('automatio-' . strtolower($name));
        }
        return [
            'about' => self::company($subject),
            'allowed' => $allowed,
            'labels' => $labels,
            'ready' => Settings::key() !== '',
        ];
    }

    /** @return AutomatioAnswer[] */
    public static function saved(string $model, string $code): array
    {
        $where = [Where::eq('model', $model), Where::eq('modelcode', $code)];
        return $code === '' ? [] : AutomatioAnswer::all($where, ['id' => 'DESC'], 0, 50);
    }

    /**
     * What the button puts into the question: the company. Nothing when the customer is a private person.
     */
    private static function company($subject): string
    {
        if (empty($subject) || $subject->personafisica) {
            return '';
        }
        $address = $subject->getDefaultAddress();
        return implode(', ', array_filter([
            Tools::fixHtml($subject->razonsocial ?: $subject->nombre),
            $subject->web,
            Tools::fixHtml($address->ciudad ?? ''),
            $address->codpais ?? '',
        ]));
    }

    private static function delete(string $model, string $code, int $id): array
    {
        $answer = new AutomatioAnswer();
        $done = $answer->load($id) && $answer->model === $model && $answer->modelcode === $code && $answer->delete();
        return ['ok' => $done, 'again' => false, 'message' => $done ? '' : Tools::trans('record-deleted-error')];
    }

    private static function save(string $nick, string $model, string $code, string $title, string $markdown): array
    {
        $answer = new AutomatioAnswer();
        $answer->answer = $markdown;
        $answer->model = $model;
        $answer->modelcode = $code;
        $answer->nick = $nick;
        $answer->title = $title;
        if (!$answer->save()) {
            throw new Automatio\AutomatioException(Tools::trans('record-save-error'), 400);
        }
        return [
            'url' => 'Edit' . $model . '?code=' . rawurlencode($code) . '&activetab=' . self::VIEW,
            'message' => Tools::trans('automatio-saved'),
        ];
    }
}
