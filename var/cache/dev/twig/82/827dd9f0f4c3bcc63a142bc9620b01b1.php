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

/* admin/marque/index.html.twig */
class __TwigTemplate_26266c3992535f7dc78b2dcfcc4034b7 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/marque/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/marque/index.html.twig"));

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

        yield "Marques | Admin";
        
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
        yield "    <div class=\"card-glass p-4\">
        <div class=\"d-flex justify-content-between align-items-center mb-3\">
            <h2 class=\"mb-0\">Gestion des marques</h2>
            <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_marque_new");
        yield "\" class=\"btn btn-gradient\">
                + Ajouter une marque
            </a>
        </div>

        ";
        // line 14
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["marques"]) || array_key_exists("marques", $context) ? $context["marques"] : (function () { throw new RuntimeError('Variable "marques" does not exist.', 14, $this->source); })()))) {
            // line 15
            yield "            <p class=\"text-muted\">Aucune marque enregistrée pour le moment.</p>
        ";
        } else {
            // line 17
            yield "            <div class=\"table-responsive\">
                <table class=\"table table-dark table-striped align-middle mb-0\">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Pays</th>
                        <th>Site web</th>
                        <th>Active</th>
                        <th>Créée le</th>
                        <th class=\"text-end\">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    ";
            // line 31
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["marques"]) || array_key_exists("marques", $context) ? $context["marques"] : (function () { throw new RuntimeError('Variable "marques" does not exist.', 31, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["marque"]) {
                // line 32
                yield "                        <tr>
                            <td>";
                // line 33
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "id", [], "any", false, false, false, 33), "html", null, true);
                yield "</td>
                            <td>";
                // line 34
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "nom", [], "any", false, false, false, 34), "html", null, true);
                yield "</td>
                            <td>";
                // line 35
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "paysOrigine", [], "any", false, false, false, 35)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "paysOrigine", [], "any", false, false, false, 35), "html", null, true)) : ("-"));
                yield "</td>
                            <td>
                                ";
                // line 37
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "siteWeb", [], "any", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 38
                    yield "                                    <a href=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "siteWeb", [], "any", false, false, false, 38), "html", null, true);
                    yield "\" target=\"_blank\" class=\"text-info\">
                                        ";
                    // line 39
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "siteWeb", [], "any", false, false, false, 39), "html", null, true);
                    yield "
                                    </a>
                                ";
                } else {
                    // line 42
                    yield "                                    -
                                ";
                }
                // line 44
                yield "                            </td>
                            <td>
                                ";
                // line 46
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "active", [], "any", false, false, false, 46)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 47
                    yield "                                    <span class=\"badge bg-success\">Active</span>
                                ";
                } else {
                    // line 49
                    yield "                                    <span class=\"badge bg-secondary\">Inactive</span>
                                ";
                }
                // line 51
                yield "                            </td>
                            <td>";
                // line 52
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "createdAt", [], "any", false, false, false, 52), "d/m/Y H:i"), "html", null, true);
                yield "</td>
                            <td class=\"text-end\">
                                <a href=\"";
                // line 54
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_marque_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "id", [], "any", false, false, false, 54)]), "html", null, true);
                yield "\"
                                   class=\"btn btn-sm btn-outline-light\">
                                    Modifier
                                </a>
                                <form method=\"post\"
                                      action=\"";
                // line 59
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_marque_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "id", [], "any", false, false, false, 59)]), "html", null, true);
                yield "\"
                                      class=\"d-inline\"
                                      onsubmit=\"return confirm('Supprimer cette marque ?');\">
                                    <input type=\"hidden\" name=\"_token\"
                                           value=\"";
                // line 63
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete_marque_" . CoreExtension::getAttribute($this->env, $this->source, $context["marque"], "id", [], "any", false, false, false, 63))), "html", null, true);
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
            unset($context['_seq'], $context['_key'], $context['marque'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 71
            yield "                    </tbody>
                </table>
            </div>
        ";
        }
        // line 75
        yield "    </div>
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
        return "admin/marque/index.html.twig";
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
        return array (  229 => 75,  223 => 71,  209 => 63,  202 => 59,  194 => 54,  189 => 52,  186 => 51,  182 => 49,  178 => 47,  176 => 46,  172 => 44,  168 => 42,  162 => 39,  157 => 38,  155 => 37,  150 => 35,  146 => 34,  142 => 33,  139 => 32,  135 => 31,  119 => 17,  115 => 15,  113 => 14,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Marques | Admin{% endblock %}

{% block body %}
    <div class=\"card-glass p-4\">
        <div class=\"d-flex justify-content-between align-items-center mb-3\">
            <h2 class=\"mb-0\">Gestion des marques</h2>
            <a href=\"{{ path('admin_marque_new') }}\" class=\"btn btn-gradient\">
                + Ajouter une marque
            </a>
        </div>

        {% if marques is empty %}
            <p class=\"text-muted\">Aucune marque enregistrée pour le moment.</p>
        {% else %}
            <div class=\"table-responsive\">
                <table class=\"table table-dark table-striped align-middle mb-0\">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Pays</th>
                        <th>Site web</th>
                        <th>Active</th>
                        <th>Créée le</th>
                        <th class=\"text-end\">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    {% for marque in marques %}
                        <tr>
                            <td>{{ marque.id }}</td>
                            <td>{{ marque.nom }}</td>
                            <td>{{ marque.paysOrigine ?: '-' }}</td>
                            <td>
                                {% if marque.siteWeb %}
                                    <a href=\"{{ marque.siteWeb }}\" target=\"_blank\" class=\"text-info\">
                                        {{ marque.siteWeb }}
                                    </a>
                                {% else %}
                                    -
                                {% endif %}
                            </td>
                            <td>
                                {% if marque.active %}
                                    <span class=\"badge bg-success\">Active</span>
                                {% else %}
                                    <span class=\"badge bg-secondary\">Inactive</span>
                                {% endif %}
                            </td>
                            <td>{{ marque.createdAt|date('d/m/Y H:i') }}</td>
                            <td class=\"text-end\">
                                <a href=\"{{ path('admin_marque_edit', {id: marque.id}) }}\"
                                   class=\"btn btn-sm btn-outline-light\">
                                    Modifier
                                </a>
                                <form method=\"post\"
                                      action=\"{{ path('admin_marque_delete', {id: marque.id}) }}\"
                                      class=\"d-inline\"
                                      onsubmit=\"return confirm('Supprimer cette marque ?');\">
                                    <input type=\"hidden\" name=\"_token\"
                                           value=\"{{ csrf_token('delete_marque_' ~ marque.id) }}\">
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
{% endblock %}
", "admin/marque/index.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\admin\\marque\\index.html.twig");
    }
}
