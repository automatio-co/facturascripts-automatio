<?php

namespace FacturaScripts\Plugins\Automatio\Model;

use FacturaScripts\Core\Template\ModelClass;
use FacturaScripts\Core\Template\ModelTrait;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\Automatio\Lib\Automatio\Markdown;

/**
 * An answer that somebody saved beside a customer or a supplier.
 */
class AutomatioAnswer extends ModelClass
{
    use ModelTrait;

    /** @var string The answer as Markdown. */
    public $answer;

    /** @var string */
    public $creation_date;

    /** @var int */
    public $id;

    /** @var string Cliente or Proveedor */
    public $model;

    /** @var string */
    public $modelcode;

    /** @var string */
    public $nick;

    /** @var string */
    public $title;

    public function clear(): void
    {
        parent::clear();
        $this->creation_date = Tools::dateTime();
    }

    /** The answer as HTML in which everything the agent wrote is escaped. */
    public function html(): string
    {
        return Markdown::toHtml($this->answer);
    }

    public static function tableName(): string
    {
        return 'automatio_answers';
    }

    public function test(): bool
    {
        $this->title = mb_substr(trim((string)$this->title), 0, 200);
        return !empty($this->answer) && !empty($this->modelcode) && parent::test();
    }
}
