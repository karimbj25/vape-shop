<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* admin/stock/index.html.twig */
class __TwigTemplate_911557a4ccdb469147ae907e2fbd8169 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/stock/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/stock/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Stock | Admin";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "    <div class=\"row\">
        <div class=\"col-md-8 mb-3\">
            <div class=\"card-glass p-4\">
                <div class=\"d-flex justify-content-between align-items-center mb-3\">
                    <h2 class=\"mb-0\">Suivi du stock</h2>
                    <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_stock_new");
        yield "\" class=\"btn btn-gradient\">
                        + Nouvelle ligne de stock
                    </a>
                </div>

                ";
        // line 16
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["stocks"]) || array_key_exists("stocks", $context) ? $context["stocks"] : (function () { throw new RuntimeError('Variable "stocks" does not exist.', 16, $this->source); })()))) {
            // line 17
            yield "                    <p class=\"text-muted\">Aucune ligne de stock pour le moment.</p>
                ";
        } else {
            // line 19
            yield "                    <div class=\"table-responsive\">
                        <table class=\"table table-dark table-striped align-middle mb-0\">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Référence</th>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Seuil</th>
                                <th>Entrepôt</th>
                                <th>MAJ</th>
                                <th class=\"text-end\">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            ";
            // line 34
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["stocks"]) || array_key_exists("stocks", $context) ? $context["stocks"] : (function () { throw new RuntimeError('Variable "stocks" does not exist.', 34, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["s"]) {
                // line 35
                yield "                                <tr>
                                    <td>";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "id", [], "any", false, false, false, 36), "html", null, true);
                yield "</td>
                                    <td>";
                // line 37
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "reference", [], "any", false, false, false, 37), "html", null, true);
                yield "</td>
                                    <td>";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "nomProduit", [], "any", false, false, false, 38), "html", null, true);
                yield "</td>
                                    <td>
                                        ";
                // line 40
                if (( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["s"], "seuilAlerte", [], "any", false, false, false, 40)) && (CoreExtension::getAttribute($this->env, $this->source, $context["s"], "quantite", [], "any", false, false, false, 40) <= CoreExtension::getAttribute($this->env, $this->source, $context["s"], "seuilAlerte", [], "any", false, false, false, 40)))) {
                    // line 41
                    yield "                                            <span class=\"text-danger fw-bold\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "quantite", [], "any", false, false, false, 41), "html", null, true);
                    yield "</span>
                                        ";
                } else {
                    // line 43
                    yield "                                            ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "quantite", [], "any", false, false, false, 43), "html", null, true);
                    yield "
                                        ";
                }
                // line 45
                yield "                                    </td>
                                    <td>";
                // line 46
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["s"], "seuilAlerte", [], "any", true, true, false, 46) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["s"], "seuilAlerte", [], "any", false, false, false, 46)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "seuilAlerte", [], "any", false, false, false, 46), "html", null, true)) : ("-"));
                yield "</td>
                                    <td>";
                // line 47
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["s"], "entrepot", [], "any", true, true, false, 47) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["s"], "entrepot", [], "any", false, false, false, 47)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "entrepot", [], "any", false, false, false, 47), "html", null, true)) : ("-"));
                yield "</td>
                                    <td>";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["s"], "updatedAt", [], "any", false, false, false, 48), "d/m/Y H:i"), "html", null, true);
                yield "</td>
                                    <td class=\"text-end\">
                                        <a href=\"";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_stock_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["s"], "id", [], "any", false, false, false, 50)]), "html", null, true);
                yield "\"
                                           class=\"btn btn-sm btn-outline-light\">
                                            Modifier
                                        </a>
                                        <form method=\"post\"
                                              action=\"";
                // line 55
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_stock_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["s"], "id", [], "any", false, false, false, 55)]), "html", null, true);
                yield "\"
                                              class=\"d-inline\"
                                              onsubmit=\"return confirm('Supprimer cette ligne de stock ?');\">
                                            <input type=\"hidden\" name=\"_token\"
                                                   value=\"";
                // line 59
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete_stock_" . CoreExtension::getAttribute($this->env, $this->source, $context["s"], "id", [], "any", false, false, false, 59))), "html", null, true);
                yield "\">
                                            <button class=\"btn btn-sm btn-outline-danger\">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['s'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 67
            yield "                            </tbody>
                        </table>
                    </div>
                ";
        }
        // line 71
        yield "            </div>
        </div>

        <div class=\"col-md-4\">
            ";
        // line 75
        if ((($tmp = (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 75, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 76
            yield "                <div class=\"card-glass p-4\">
                    <h3 class=\"mb-3\">Éditer / créer une ligne</h3>
                    ";
            // line 78
            yield             $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 78, $this->source); })()), 'form_start');
            yield "
                    <div class=\"mb-3\">
                        ";
            // line 80
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 80, $this->source); })()), "reference", [], "any", false, false, false, 80), 'label');
            yield "
                        ";
            // line 81
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 81, $this->source); })()), "reference", [], "any", false, false, false, 81), 'widget', ["attr" => ["class" => "form-control"]]);
            yield "
                        ";
            // line 82
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 82, $this->source); })()), "reference", [], "any", false, false, false, 82), 'errors');
            yield "
                    </div>
                    <div class=\"mb-3\">
                        ";
            // line 85
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 85, $this->source); })()), "nomProduit", [], "any", false, false, false, 85), 'label');
            yield "
                        ";
            // line 86
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 86, $this->source); })()), "nomProduit", [], "any", false, false, false, 86), 'widget', ["attr" => ["class" => "form-control"]]);
            yield "
                        ";
            // line 87
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 87, $this->source); })()), "nomProduit", [], "any", false, false, false, 87), 'errors');
            yield "
                    </div>
                    <div class=\"mb-3\">
                        ";
            // line 90
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 90, $this->source); })()), "quantite", [], "any", false, false, false, 90), 'label');
            yield "
                        ";
            // line 91
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 91, $this->source); })()), "quantite", [], "any", false, false, false, 91), 'widget', ["attr" => ["class" => "form-control"]]);
            yield "
                        ";
            // line 92
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 92, $this->source); })()), "quantite", [], "any", false, false, false, 92), 'errors');
            yield "
                    </div>
                    <div class=\"mb-3\">
                        ";
            // line 95
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 95, $this->source); })()), "seuilAlerte", [], "any", false, false, false, 95), 'label');
            yield "
                        ";
            // line 96
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 96, $this->source); })()), "seuilAlerte", [], "any", false, false, false, 96), 'widget', ["attr" => ["class" => "form-control"]]);
            yield "
                        ";
            // line 97
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 97, $this->source); })()), "seuilAlerte", [], "any", false, false, false, 97), 'errors');
            yield "
                    </div>
                    <div class=\"mb-3\">
                        ";
            // line 100
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 100, $this->source); })()), "entrepot", [], "any", false, false, false, 100), 'label');
            yield "
                        ";
            // line 101
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 101, $this->source); })()), "entrepot", [], "any", false, false, false, 101), 'widget', ["attr" => ["class" => "form-control"]]);
            yield "
                        ";
            // line 102
            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 102, $this->source); })()), "entrepot", [], "any", false, false, false, 102), 'errors');
            yield "
                    </div>

                    <button class=\"btn btn-gradient w-100 mt-2\">
                        Enregistrer
                    </button>
                    ";
            // line 108
            yield             $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["stockForm"]) || array_key_exists("stockForm", $context) ? $context["stockForm"] : (function () { throw new RuntimeError('Variable "stockForm" does not exist.', 108, $this->source); })()), 'form_end');
            yield "
                </div>
            ";
        }
        // line 111
        yield "        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "admin/stock/index.html.twig";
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
    public function getDebugInfo(): array
    {
        return array (  319 => 111,  313 => 108,  304 => 102,  300 => 101,  296 => 100,  290 => 97,  286 => 96,  282 => 95,  276 => 92,  272 => 91,  268 => 90,  262 => 87,  258 => 86,  254 => 85,  248 => 82,  244 => 81,  240 => 80,  235 => 78,  231 => 76,  229 => 75,  223 => 71,  217 => 67,  203 => 59,  196 => 55,  188 => 50,  183 => 48,  179 => 47,  175 => 46,  172 => 45,  166 => 43,  160 => 41,  158 => 40,  153 => 38,  149 => 37,  145 => 36,  142 => 35,  138 => 34,  121 => 19,  117 => 17,  115 => 16,  107 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Stock | Admin{% endblock %}

{% block body %}
    <div class=\"row\">
        <div class=\"col-md-8 mb-3\">
            <div class=\"card-glass p-4\">
                <div class=\"d-flex justify-content-between align-items-center mb-3\">
                    <h2 class=\"mb-0\">Suivi du stock</h2>
                    <a href=\"{{ path('admin_stock_new') }}\" class=\"btn btn-gradient\">
                        + Nouvelle ligne de stock
                    </a>
                </div>

                {% if stocks is empty %}
                    <p class=\"text-muted\">Aucune ligne de stock pour le moment.</p>
                {% else %}
                    <div class=\"table-responsive\">
                        <table class=\"table table-dark table-striped align-middle mb-0\">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Référence</th>
                                <th>Produit</th>
                                <th>Quantité</th>
                                <th>Seuil</th>
                                <th>Entrepôt</th>
                                <th>MAJ</th>
                                <th class=\"text-end\">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            {% for s in stocks %}
                                <tr>
                                    <td>{{ s.id }}</td>
                                    <td>{{ s.reference }}</td>
                                    <td>{{ s.nomProduit }}</td>
                                    <td>
                                        {% if s.seuilAlerte is not null and s.quantite <= s.seuilAlerte %}
                                            <span class=\"text-danger fw-bold\">{{ s.quantite }}</span>
                                        {% else %}
                                            {{ s.quantite }}
                                        {% endif %}
                                    </td>
                                    <td>{{ s.seuilAlerte ?? '-' }}</td>
                                    <td>{{ s.entrepot ?? '-' }}</td>
                                    <td>{{ s.updatedAt|date('d/m/Y H:i') }}</td>
                                    <td class=\"text-end\">
                                        <a href=\"{{ path('admin_stock_edit', {id: s.id}) }}\"
                                           class=\"btn btn-sm btn-outline-light\">
                                            Modifier
                                        </a>
                                        <form method=\"post\"
                                              action=\"{{ path('admin_stock_delete', {id: s.id}) }}\"
                                              class=\"d-inline\"
                                              onsubmit=\"return confirm('Supprimer cette ligne de stock ?');\">
                                            <input type=\"hidden\" name=\"_token\"
                                                   value=\"{{ csrf_token('delete_stock_' ~ s.id) }}\">
                                            <button class=\"btn btn-sm btn-outline-danger\">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            {% endfor %}
                            </tbody>
                        </table>
                    </div>
                {% endif %}
            </div>
        </div>

        <div class=\"col-md-4\">
            {% if stockForm %}
                <div class=\"card-glass p-4\">
                    <h3 class=\"mb-3\">Éditer / créer une ligne</h3>
                    {{ form_start(stockForm) }}
                    <div class=\"mb-3\">
                        {{ form_label(stockForm.reference) }}
                        {{ form_widget(stockForm.reference, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(stockForm.reference) }}
                    </div>
                    <div class=\"mb-3\">
                        {{ form_label(stockForm.nomProduit) }}
                        {{ form_widget(stockForm.nomProduit, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(stockForm.nomProduit) }}
                    </div>
                    <div class=\"mb-3\">
                        {{ form_label(stockForm.quantite) }}
                        {{ form_widget(stockForm.quantite, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(stockForm.quantite) }}
                    </div>
                    <div class=\"mb-3\">
                        {{ form_label(stockForm.seuilAlerte) }}
                        {{ form_widget(stockForm.seuilAlerte, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(stockForm.seuilAlerte) }}
                    </div>
                    <div class=\"mb-3\">
                        {{ form_label(stockForm.entrepot) }}
                        {{ form_widget(stockForm.entrepot, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(stockForm.entrepot) }}
                    </div>

                    <button class=\"btn btn-gradient w-100 mt-2\">
                        Enregistrer
                    </button>
                    {{ form_end(stockForm) }}
                </div>
            {% endif %}
        </div>
    </div>
{% endblock %}

", "admin/stock/index.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\admin\\stock\\index.html.twig");
    }
}
