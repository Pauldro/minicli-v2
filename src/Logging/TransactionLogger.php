<?php namespace Pauldro\Minicli\v2\Logging;
// Minicli 
use Minicli\App as MinicliApp;
use Minicli\ServiceInterface;
// Pauldro Minicli
use Pauldro\Minicli\v2\App\App;
use Pauldro\Minicli\v2\Cmd\CommandCall;
// Lib
use Lib\Services\Logger\LogFile;

/**
 * @property Logger      $log
 * @property CommandCall $input
 * @property bool        $isOpen  Is transaction open?
 */
class TransactionLogger implements ServiceInterface {
    const TRANSACTION_DELIMITER_CHAR = '*';
    const DATE_FORMAT = 'D M d H:i:s T';
    const LOG = LogFile::Command;
    const LINEPREFIX = '**';

    protected Logger $log;
    protected CommandCall $input;
    protected bool $isOpen = false;

/* =============================================================
    Setters
============================================================= */
    public function setInput(CommandCall $input): void
    {
        $this->input = $input;
    }

/* =============================================================
    ServiceInterface functions
============================================================= */
    /**
     * @param  App $app
     * @return void
     */
    public function load(MinicliApp $app): void
    {
        $this->log   = $app->log;

        if ($this->log->getLastLogLine(static::LOG) != $this->transactionDelimiter()) {
            $this->log($this->transactionDelimiter(), false);
        }
    }

/* =============================================================
    Logging
============================================================= */
    public function log(string $msg, bool $addPrefix = true): void 
    {
        if ($addPrefix) {
            $msg = self::LINEPREFIX . ' ' . ltrim($msg, self::LINEPREFIX);
        }
        $this->log->logSimple($msg, static::LOG);
    }

    public function start(): void
    {   
        $cmd = $this->generateInputCmd();
        $this->log($this->transactionDelimiter(), false);
        $this->log("$cmd - Start Time: " . date(static::DATE_FORMAT));
        $this->isOpen = true;
    }

    public function end(string $msg = ''): void
    {
        if ($msg) {
            $this->log($msg);
        }

        $cmd = $this->generateInputCmd();
        $this->log("$cmd - End Time: " . date(static::DATE_FORMAT));
        $this->log($this->transactionDelimiter(), false);
        $this->isOpen = false;
    }

/* =============================================================
    Supplemental
============================================================= */
    protected function transactionDelimiter(): string
    {
        return str_pad('', 35, self::TRANSACTION_DELIMITER_CHAR);
    }

    protected function generateInputCmd(): string
    {
        $cmd = $this->input->command;
        if ($this->input->subcommand != 'default') {
            $cmd .= " {$this->input->subcommand}";
        }
        return $cmd;
    }
}