<?php

declare(strict_types = 1);

namespace Civi\Handbook;

use PHPUnit\Framework\TestCase;

/**
 * @covers \Civi\Handbook\Diagrams
 */
final class DiagramsTest extends TestCase {

  private static function html(string $markdown): string {
    return (new Renderer(static fn (string $path): string => '/' . $path))->render('x', $markdown)['html'];
  }

  public function testAMermaidBlockIsADiagram(): void {
    $this->assertTrue(Diagrams::present(self::html("```mermaid\nflowchart LR\n  a --> b\n```")));
    $this->assertTrue(Diagrams::present(self::html("~~~mermaid title\nflowchart LR\n~~~")));
  }

  public function testOtherCodeAndTextAboutMermaidAreNot(): void {
    $this->assertFalse(Diagrams::present(self::html("```\nflowchart LR\n```")));
    $this->assertFalse(Diagrams::present(self::html("```yaml\nmermaid: true\n```")));
    $this->assertFalse(Diagrams::present(self::html('Write `<code class="language-mermaid">` by hand.')));
    $this->assertFalse(Diagrams::present(self::html('<code class="language-mermaid">raw</code>')));
  }

}
