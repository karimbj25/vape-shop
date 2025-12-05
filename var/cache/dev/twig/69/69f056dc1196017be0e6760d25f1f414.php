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

/* front/commande/historique.html.twig */
class __TwigTemplate_86810915135ff02cd8ced309dc4e8321 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "front/commande/historique.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "front/commande/historique.html.twig"));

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

        yield "Mes commandes | VapeShop";
        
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
        <h2 class=\"mb-3\">Historique des commandes</h2>

        ";
        // line 9
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["commandes"]) || array_key_exists("commandes", $context) ? $context["commandes"] : (function () { throw new RuntimeError('Variable "commandes" does not exist.', 9, $this->source); })()))) {
            // line 10
            yield "            <p class=\"text-muted\">Vous n'avez pas encore passé de commande.</p>
            <a href=\"";
            // line 11
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("commande_checkout");
            yield "\" class=\"btn btn-gradient mt-2\">
                Passer une commande
            </a>
        ";
        } else {
            // line 15
            yield "            <div class=\"table-responsive\">
                <table class=\"table table-dark table-striped align-middle mb-0\">
                    <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Date</th>
                        <th>Nom</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                    </thead>
                    <tbody>
                    ";
            // line 27
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["commandes"]) || array_key_exists("commandes", $context) ? $context["commandes"] : (function () { throw new RuntimeError('Variable "commandes" does not exist.', 27, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["commande"]) {
                // line 28
                yield "                        <tr>
                            <td>";
                // line 29
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "reference", [], "any", false, false, false, 29), "html", null, true);
                yield "</td>
                            <td>";
                // line 30
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "createdAt", [], "any", false, false, false, 30), "d/m/Y H:i"), "html", null, true);
                yield "</td>
                            <td>";
                // line 31
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "clientNom", [], "any", false, false, false, 31), "html", null, true);
                yield "</td>
                            <td>";
                // line 32
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "total", [], "any", false, false, false, 32), 2, ",", " "), "html", null, true);
                yield " €</td>
                            <td>
                            <span class=\"badge
                                ";
                // line 35
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", false, false, false, 35) == Twig\Extension\CoreExtension::constant("App\\\\Entity\\\\Commande::STATUT_EN_ATTENTE"))) {
                    yield " bg-secondary
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 36
$context["commande"], "statut", [], "any", false, false, false, 36) == Twig\Extension\CoreExtension::constant("App\\\\Entity\\\\Commande::STATUT_EN_PREPARATION"))) {
                    yield " bg-warning
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 37
$context["commande"], "statut", [], "any", false, false, false, 37) == Twig\Extension\CoreExtension::constant("App\\\\Entity\\\\Commande::STATUT_EXPEDIEE"))) {
                    yield " bg-info
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 38
$context["commande"], "statut", [], "any", false, false, false, 38) == Twig\Extension\CoreExtension::constant("App\\\\Entity\\\\Commande::STATUT_LIVREE"))) {
                    yield " bg-success
                                ";
                } elseif ((CoreExtension::getAttribute($this->env, $this->source,                 // line 39
$context["commande"], "statut", [], "any", false, false, false, 39) == Twig\Extension\CoreExtension::constant("App\\\\Entity\\\\Commande::STATUT_ANNULEE"))) {
                    yield " bg-danger
                                ";
                }
                // line 41
                yield "                            \">
                                ";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statutLabel", [], "any", false, false, false, 42), "html", null, true);
                yield "
                            </span>
                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['commande'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 47
            yield "                    </tbody>
                </table>
            </div>
        ";
        }
        // line 51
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
        return "front/commande/historique.html.twig";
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
        return array (  197 => 51,  191 => 47,  180 => 42,  177 => 41,  172 => 39,  168 => 38,  164 => 37,  160 => 36,  156 => 35,  150 => 32,  146 => 31,  142 => 30,  138 => 29,  135 => 28,  131 => 27,  117 => 15,  110 => 11,  107 => 10,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mes commandes | VapeShop{% endblock %}

{% block body %}
    <div class=\"card-glass p-4\">
        <h2 class=\"mb-3\">Historique des commandes</h2>

        {% if commandes is empty %}
            <p class=\"text-muted\">Vous n'avez pas encore passé de commande.</p>
            <a href=\"{{ path('commande_checkout') }}\" class=\"btn btn-gradient mt-2\">
                Passer une commande
            </a>
        {% else %}
            <div class=\"table-responsive\">
                <table class=\"table table-dark table-striped align-middle mb-0\">
                    <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Date</th>
                        <th>Nom</th>
                        <th>Montant</th>
                        <th>Statut</th>
                    </tr>
                    </thead>
                    <tbody>
                    {% for commande in commandes %}
                        <tr>
                            <td>{{ commande.reference }}</td>
                            <td>{{ commande.createdAt|date('d/m/Y H:i') }}</td>
                            <td>{{ commande.clientNom }}</td>
                            <td>{{ commande.total|number_format(2, ',', ' ') }} €</td>
                            <td>
                            <span class=\"badge
                                {% if commande.statut == constant('App\\\\\\\\Entity\\\\\\\\Commande::STATUT_EN_ATTENTE') %} bg-secondary
                                {% elseif commande.statut == constant('App\\\\\\\\Entity\\\\\\\\Commande::STATUT_EN_PREPARATION') %} bg-warning
                                {% elseif commande.statut == constant('App\\\\\\\\Entity\\\\\\\\Commande::STATUT_EXPEDIEE') %} bg-info
                                {% elseif commande.statut == constant('App\\\\\\\\Entity\\\\\\\\Commande::STATUT_LIVREE') %} bg-success
                                {% elseif commande.statut == constant('App\\\\\\\\Entity\\\\\\\\Commande::STATUT_ANNULEE') %} bg-danger
                                {% endif %}
                            \">
                                {{ commande.statutLabel }}
                            </span>
                            </td>
                        </tr>
                    {% endfor %}
                    </tbody>
                </table>
            </div>
        {% endif %}
    </div>
{% endblock %}
", "front/commande/historique.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\front\\commande\\historique.html.twig");
    }
}
