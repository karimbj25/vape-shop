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

/* account/adresses.html.twig */
class __TwigTemplate_25be8ff35497431ab09002ce06f06fe2 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/adresses.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/adresses.html.twig"));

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

        yield "Mes adresses | VapeShop";
        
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
            <h2 class=\"mb-0\">Mes adresses</h2>
            <a href=\"";
        // line 9
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_account_adresse_new");
        yield "\" class=\"btn btn-gradient\">
                + Ajouter une adresse
            </a>
        </div>

        ";
        // line 14
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["adresses"]) || array_key_exists("adresses", $context) ? $context["adresses"] : (function () { throw new RuntimeError('Variable "adresses" does not exist.', 14, $this->source); })()))) {
            // line 15
            yield "            <p class=\"text-muted\">Vous n'avez pas encore d'adresse enregistrée.</p>
        ";
        } else {
            // line 17
            yield "            <div class=\"row g-3\">
                ";
            // line 18
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["adresses"]) || array_key_exists("adresses", $context) ? $context["adresses"] : (function () { throw new RuntimeError('Variable "adresses" does not exist.', 18, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["adresse"]) {
                // line 19
                yield "                    <div class=\"col-md-6\">
                        <div class=\"card-glass p-3\">
                            <p class=\"mb-1\">";
                // line 21
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "rue", [], "any", false, false, false, 21), "html", null, true);
                yield "</p>
                            <p class=\"mb-1\">";
                // line 22
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "codePostal", [], "any", false, false, false, 22), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "ville", [], "any", false, false, false, 22), "html", null, true);
                yield "</p>
                            <p class=\"mb-1\">";
                // line 23
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "pays", [], "any", false, false, false, 23), "html", null, true);
                yield "</p>
                            ";
                // line 24
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "telephone", [], "any", false, false, false, 24)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 25
                    yield "                                <p class=\"mb-1\">📞 ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "telephone", [], "any", false, false, false, 25), "html", null, true);
                    yield "</p>
                            ";
                }
                // line 27
                yield "
                            <div class=\"mt-2 d-flex gap-2\">
                                <a href=\"";
                // line 29
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_account_adresse_edit", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "id", [], "any", false, false, false, 29)]), "html", null, true);
                yield "\"
                                   class=\"btn btn-sm btn-outline-light\">
                                    Modifier
                                </a>

                                <form method=\"post\"
                                      action=\"";
                // line 35
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_account_adresse_delete", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "id", [], "any", false, false, false, 35)]), "html", null, true);
                yield "\"
                                      onsubmit=\"return confirm('Supprimer cette adresse ?');\">
                                    <input type=\"hidden\" name=\"_token\"
                                           value=\"";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete_adresse_" . CoreExtension::getAttribute($this->env, $this->source, $context["adresse"], "id", [], "any", false, false, false, 38))), "html", null, true);
                yield "\">
                                    <button class=\"btn btn-sm btn-outline-danger\">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['adresse'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 47
            yield "            </div>
        ";
        }
        // line 49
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
        return "account/adresses.html.twig";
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
        return array (  190 => 49,  186 => 47,  171 => 38,  165 => 35,  156 => 29,  152 => 27,  146 => 25,  144 => 24,  140 => 23,  134 => 22,  130 => 21,  126 => 19,  122 => 18,  119 => 17,  115 => 15,  113 => 14,  105 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mes adresses | VapeShop{% endblock %}

{% block body %}
    <div class=\"card-glass p-4\">
        <div class=\"d-flex justify-content-between align-items-center mb-3\">
            <h2 class=\"mb-0\">Mes adresses</h2>
            <a href=\"{{ path('app_account_adresse_new') }}\" class=\"btn btn-gradient\">
                + Ajouter une adresse
            </a>
        </div>

        {% if adresses is empty %}
            <p class=\"text-muted\">Vous n'avez pas encore d'adresse enregistrée.</p>
        {% else %}
            <div class=\"row g-3\">
                {% for adresse in adresses %}
                    <div class=\"col-md-6\">
                        <div class=\"card-glass p-3\">
                            <p class=\"mb-1\">{{ adresse.rue }}</p>
                            <p class=\"mb-1\">{{ adresse.codePostal }} {{ adresse.ville }}</p>
                            <p class=\"mb-1\">{{ adresse.pays }}</p>
                            {% if adresse.telephone %}
                                <p class=\"mb-1\">📞 {{ adresse.telephone }}</p>
                            {% endif %}

                            <div class=\"mt-2 d-flex gap-2\">
                                <a href=\"{{ path('app_account_adresse_edit', {id: adresse.id}) }}\"
                                   class=\"btn btn-sm btn-outline-light\">
                                    Modifier
                                </a>

                                <form method=\"post\"
                                      action=\"{{ path('app_account_adresse_delete', {id: adresse.id}) }}\"
                                      onsubmit=\"return confirm('Supprimer cette adresse ?');\">
                                    <input type=\"hidden\" name=\"_token\"
                                           value=\"{{ csrf_token('delete_adresse_' ~ adresse.id) }}\">
                                    <button class=\"btn btn-sm btn-outline-danger\">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                {% endfor %}
            </div>
        {% endif %}
    </div>
{% endblock %}
", "account/adresses.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\account\\adresses.html.twig");
    }
}
