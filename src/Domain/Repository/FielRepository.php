<?php

namespace Mmc\Igreja\Domain\Repository;

use Mmc\Igreja\Domain\Model\Fiel;

interface FielRepository
{
    public function todosFieis(): array;
    public function save(Fiel $fiel): bool;
    public function remove(Fiel $fiel): bool;
}