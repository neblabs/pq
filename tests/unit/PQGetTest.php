<?php

namespace Neblabs\PQ\Test\unit;

use Neblabs\PQ\PQGetCommand;
use PHPUnit\Framework\TestCase;

class PQGetTest extends TestCase
{
    public function test_array_assoc()
    {
        $command = new PQGetCommand();
        $file = __DIR__ . '/fixtures/array-assoc.php';

        ob_start();

        $command->get($file, ['version']);

        $result = ob_get_clean();

        $this->assertSame('1.2.3', $result);
    }

    public function testBooleans()
    {
        $command = new PQGetCommand();
        $file = __DIR__ . '/fixtures/booleans.php';

        ob_start();

        $exitCode = $command->get($file, ['enabled']);

        $this->assertSame('true', ob_get_clean());
        $this->assertSame(0, $exitCode);

        ob_start();

        $exitCode = $command->get($file, ['disabled']);

        $this->assertSame('false', ob_get_clean());
        $this->assertSame(0, $exitCode);

        ## here the val doesn't exist, so nothing is printed and 1 is returned

        ob_start();

        $exitCode = $command->get($file, ['idontexist']);

        $this->assertSame('', ob_get_clean());
        $this->assertSame(1, $exitCode);
    }

    public function test_merging_of_two_files_default_replacing()
    {
        $command = new PQGetCommand();
        $file1 = __DIR__ . '/fixtures/file-one.php';
        $file2 = __DIR__ . '/fixtures/file-two.php';

        ob_start();

        $command->get($file1, [$file2, 'user.middleAndLast']);

        $result = ob_get_clean();

        $this->assertSame("Serna", $result);
    }

    public function test_merging_of_two_files_option_append()
    {
        $command = new PQGetCommand();
        $file1 = __DIR__ . '/fixtures/file-one.php';
        $file2 = __DIR__ . '/fixtures/file-two.php';

        ob_start();

        $command->get($file1, [$file2, 'user.middleAndLast'], true);


        $result = ob_get_clean();

        $this->assertSame("F.\nSerna", $result);
    }


}