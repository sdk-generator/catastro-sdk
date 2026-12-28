<?php
declare(strict_types=1);

namespace CatastroSDK\Collections\DnprcResponse\ConsultaDnprcResult\Bico;

use \CatastroSDK\DTOs\DnprcResponse\ConsultaDnprcResult\Bico\Lcons\Item;
use \TypedArray\TypedCollection;

final class Lcons extends TypedCollection
{
    protected Item $type;
}
