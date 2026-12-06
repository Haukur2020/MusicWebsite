<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* core/themes/default_admin/templates/dataset/table.html.twig */
class __TwigTemplate_f8a663b58f120392cc5278b73d55d5ec extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        $this->sandbox = $env->getExtension(SandboxExtension::class)->getChecker();
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 41
        yield "
";
        // line 42
        $macros["͜macros"] = $this->macros["͜macros"] = $this->getMacroNamespace();
        // line 43
        yield "
";
        // line 79
        yield "
<div class=\"layer-wrapper\">
  ";
        // line 81
        if ((($tmp = ($context["header"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 82
            yield "    ";
            if ((($tmp = ($context["sticky"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 83
                yield "      <table class=\"sticky-table-header syncscroll\" name=\"sticky-header\" hidden>
        ";
                // line 84
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($macros["͜macros"] ?? $this->throwUninitializedMacroNamespace(84))->call("table_header", [($context["header"] ?? null)], $context, 84, $this->source));
                yield "
      </table>
    ";
            }
            // line 87
            yield "  <div class=\"table-scroll-wrapper horizontal-scroll-shadow syncscroll\" name=\"sticky-header\">
  ";
        }
        // line 89
        yield "    <table";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["attributes"] ?? null), "html", null, true);
        yield ">
      ";
        // line 90
        if ((($tmp = ($context["caption"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 91
            yield "        <caption>";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["caption"] ?? null), "html", null, true);
            yield "</caption>
      ";
        }
        // line 93
        yield "
      ";
        // line 94
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["colgroups"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["colgroup"]) {
            // line 95
            yield "        ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["colgroup"], "cols", [], "any", false, false, true, 95)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 96
                yield "          <colgroup";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["colgroup"], "attributes", [], "any", false, false, true, 96), "html", null, true);
                yield ">
            ";
                // line 97
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["colgroup"], "cols", [], "any", false, false, true, 97));
                foreach ($context['_seq'] as $context["_key"] => $context["col"]) {
                    // line 98
                    yield "              <col";
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["col"], "attributes", [], "any", false, false, true, 98), "html", null, true);
                    yield " />
            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['col'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 100
                yield "          </colgroup>
        ";
            } else {
                // line 102
                yield "          <colgroup";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["colgroup"], "attributes", [], "any", false, false, true, 102), "html", null, true);
                yield " />
        ";
            }
            // line 104
            yield "      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['colgroup'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 105
        yield "
      ";
        // line 106
        if ((($tmp = ($context["header"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 107
            yield "        ";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($macros["͜macros"] ?? $this->throwUninitializedMacroNamespace(107))->call("table_header", [($context["header"] ?? null)], $context, 107, $this->source));
            yield "
      ";
        }
        // line 109
        yield "
      ";
        // line 110
        if ((($tmp = ($context["rows"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 111
            yield "        <tbody>
          ";
            // line 112
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["rows"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
                // line 113
                yield "            ";
                // line 114
                $context["row_classes"] = [(( !(($tmp =                 // line 115
($context["no_striping"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (Twig\Extension\CoreExtension::cycle(["odd", "even"], CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, true, 115))) : (""))];
                // line 118
                yield "            <tr";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "attributes", [], "any", false, false, true, 118), "addClass", [($context["row_classes"] ?? null)], "method", false, false, true, 118), "html", null, true);
                yield ">
              ";
                // line 119
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "cells", [], "any", false, false, true, 119));
                foreach ($context['_seq'] as $context["_key"] => $context["cell"]) {
                    // line 120
                    yield "                <";
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "tag", [], "any", false, false, true, 120), "html", null, true);
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "attributes", [], "any", false, false, true, 120), "html", null, true);
                    yield ">";
                    // line 121
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "content", [], "any", false, false, true, 121), "html", null, true);
                    // line 122
                    yield "</";
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "tag", [], "any", false, false, true, 122), "html", null, true);
                    yield ">
              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['cell'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 124
                yield "            </tr>
          ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['row'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 126
            yield "        </tbody>
      ";
        } elseif ((($tmp =         // line 127
($context["empty"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 128
            yield "        <tbody>
          <tr class=\"odd\">
            <td colspan=\"";
            // line 130
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["header_columns"] ?? null), "html", null, true);
            yield "\" class=\"empty message\">";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["empty"] ?? null), "html", null, true);
            yield "</td>
          </tr>
        </tbody>
      ";
        }
        // line 134
        yield "      ";
        if ((($tmp = ($context["footer"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 135
            yield "        <tfoot>
          ";
            // line 136
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["footer"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
                // line 137
                yield "            <tr";
                yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "attributes", [], "any", false, false, true, 137), "html", null, true);
                yield ">
              ";
                // line 138
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "cells", [], "any", false, false, true, 138));
                foreach ($context['_seq'] as $context["_key"] => $context["cell"]) {
                    // line 139
                    yield "                <";
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "tag", [], "any", false, false, true, 139), "html", null, true);
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "attributes", [], "any", false, false, true, 139), "html", null, true);
                    yield ">";
                    // line 140
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "content", [], "any", false, false, true, 140), "html", null, true);
                    // line 141
                    yield "</";
                    yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "tag", [], "any", false, false, true, 141), "html", null, true);
                    yield ">
              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['cell'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
                // line 143
                yield "            </tr>
          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['row'], $context['_parent']);
            $context = array_intersect_key($context, $_parent);
            $context += $_parent;
            // line 145
            yield "        </tfoot>
      ";
        }
        // line 147
        yield "    </table>
  ";
        // line 148
        if ((($tmp = ($context["header"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 149
            yield "  </div>
  ";
        }
        // line 151
        yield "</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["_self", "header", "sticky", "attributes", "caption", "colgroups", "rows", "no_striping", "loop", "empty", "header_columns", "footer"]);        return; yield;
    }

    protected function loadDeclaredMacros(): array
    {
        return [
            "table_header" => new \Twig\TwigMacro("table_header", function ($header = null, ...$varargs): string|Markup {
                // line 44
                $macros = $this->macros;
                $context = [
                    "header" => $header,
                    "varargs" => $varargs,
                ] + $this->env->getGlobals();

                $blocks = [];

                return ('' === $tmp = implode('', iterator_to_array((function () use (&$context, $macros, $blocks) {
                    // line 45
                    yield "  <thead>
    <tr>
      ";
                    // line 47
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(($context["header"] ?? null));
                    foreach ($context['_seq'] as $context["_key"] => $context["cell"]) {
                        // line 48
                        yield "        ";
                        if (CoreExtension::inFilter("<a", $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "content", [], "any", false, false, true, 48))))) {
                            // line 49
                            yield "          ";
                            // line 50
                            $context["cell_classes"] = ["th__item", (((($tmp = CoreExtension::getAttribute($this->env, $this->source,                             // line 52
$context["cell"], "active_table_sort", [], "any", false, false, true, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("is-active") : ("")), ((CoreExtension::inFilter("select-all", CoreExtension::getAttribute($this->env, $this->source,                             // line 53
$context["cell"], "attributes", [], "any", false, false, true, 53))) ? ("sticky-bulk-select") : (""))];
                            // line 56
                            yield "        ";
                        } else {
                            // line 57
                            yield "          ";
                            // line 58
                            $context["cell_classes"] = [(((($tmp = \Drupal\Component\Utility\Html::getClass($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source,                             // line 59
$context["cell"], "content", [], "any", false, false, true, 59)))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("th__" . \Drupal\Component\Utility\Html::getClass($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "content", [], "any", false, false, true, 59))))) : ("")), (((($tmp = CoreExtension::getAttribute($this->env, $this->source,                             // line 60
$context["cell"], "active_table_sort", [], "any", false, false, true, 60)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("is-active") : ("")), ((CoreExtension::inFilter("select-all", CoreExtension::getAttribute($this->env, $this->source,                             // line 61
$context["cell"], "attributes", [], "any", false, false, true, 61))) ? ("sticky-bulk-select") : (""))];
                            // line 64
                            yield "        ";
                        }
                        // line 65
                        yield "        <";
                        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "tag", [], "any", false, false, true, 65), "html", null, true);
                        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "attributes", [], "any", false, false, true, 65), "addClass", [($context["cell_classes"] ?? null)], "method", false, false, true, 65), "html", null, true);
                        yield ">";
                        // line 66
                        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "content", [], "any", false, false, true, 66), "html", null, true);
                        // line 67
                        if (CoreExtension::inFilter("sticky-bulk-select", ($context["cell_classes"] ?? null))) {
                            // line 68
                            yield "            <input
              type=\"checkbox\"
              class=\"form-checkbox form-boolean form-boolean--type-checkbox\"
              title=\"";
                            // line 71
                            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Select all rows in this table"));
                            yield "\"
            />
          ";
                        }
                        // line 74
                        yield "        </";
                        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["cell"], "tag", [], "any", false, false, true, 74), "html", null, true);
                        yield ">
      ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['cell'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                    // line 76
                    yield "    </tr>
  </thead>
";
                    return; yield;
                })(), false))) ? '' : new Markup($tmp, $this->env->getCharset());
            }, ["header" => false], false),
        ];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "core/themes/default_admin/templates/dataset/table.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  373 => 76,  363 => 74,  357 => 71,  352 => 68,  350 => 67,  348 => 66,  343 => 65,  340 => 64,  338 => 61,  337 => 60,  336 => 59,  335 => 58,  333 => 57,  330 => 56,  328 => 53,  327 => 52,  326 => 50,  324 => 49,  321 => 48,  317 => 47,  313 => 45,  303 => 44,  292 => 151,  288 => 149,  286 => 148,  283 => 147,  279 => 145,  271 => 143,  261 => 141,  259 => 140,  254 => 139,  250 => 138,  245 => 137,  241 => 136,  238 => 135,  235 => 134,  226 => 130,  222 => 128,  220 => 127,  217 => 126,  201 => 124,  191 => 122,  189 => 121,  184 => 120,  180 => 119,  175 => 118,  173 => 115,  172 => 114,  170 => 113,  153 => 112,  150 => 111,  148 => 110,  145 => 109,  139 => 107,  137 => 106,  134 => 105,  127 => 104,  121 => 102,  117 => 100,  107 => 98,  103 => 97,  98 => 96,  95 => 95,  91 => 94,  88 => 93,  82 => 91,  80 => 90,  75 => 89,  71 => 87,  65 => 84,  62 => 83,  59 => 82,  57 => 81,  53 => 79,  50 => 43,  48 => 42,  45 => 41,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "core/themes/default_admin/templates/dataset/table.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["import" => 42, "macro" => 44, "if" => 81, "for" => 94, "set" => 114];
        static $filters = ["escape" => 89, "render" => 48, "clean_class" => 59, "t" => 71];
        static $functions = ["cycle" => 115];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "import", 1 => "macro", 2 => "if", 3 => "for", 4 => "set"],
                [0 => "escape", 1 => "render", 2 => "clean_class", 3 => "t"],
                [0 => "cycle"],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            } elseif ($e instanceof SecurityNotAllowedTestError && isset($tests[$e->getTestName()])) {
                $e->setTemplateLine($tests[$e->getTestName()]);
            }

            throw $e;
        }

    }
}
