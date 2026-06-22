<?php

namespace OpenInTech\PrestashopModuleGenerator;

class Stub
{
    private $to;

    private $from;

    private $name;

    private $ext = 'php';

    private $replaces = [];

    private $conditions = [];

    private $canGenerate = true;

    public function setTo(string $to): self
    {
        $this->to = $to;

        return $this;
    }

    public function setFrom(string $from): self
    {
        $this->from = $from;

        return $this;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function setExt(string $ext): self
    {
        $this->ext = $ext;

        return $this;
    }

    public function addReplace(string $key, string $value): self
    {
        $this->replaces[$key] = $value;

        return $this;
    }

    public function setReplaces(array $replaces): self
    {
        $this->replaces = $replaces;

        return $this;
    }

    public function addCondition(string $key, string $value): self
    {
        $this->conditions[$key] = $value;

        return $this;
    }

    public function setConditions(array $conditions): self
    {
        $this->conditions = $conditions;

        return $this;
    }

    public function setCanGenerate(bool $canGenerate): self
    {
        $this->canGenerate = $canGenerate;

        return $this;
    }

    public function getTo(): string
    {
        return $this->to;
    }

    public function getFrom(): string
    {
        return $this->from;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getExt(): string
    {
        return $this->ext;
    }

    public function getReplaces(): array
    {
        return $this->replaces;
    }

    public function getConditions(): array
    {
        return $this->conditions;
    }

    public function canGenerate(): bool
    {
        return $this->canGenerate;
    }
}
