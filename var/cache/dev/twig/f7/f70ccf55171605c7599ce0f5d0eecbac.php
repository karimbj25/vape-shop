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

/* admin/commande/index.html.twig */
class __TwigTemplate_690c8d1b44cbfda91c31fd75f9f791bc extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/commande/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/commande/index.html.twig"));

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

        yield "Commandes | Admin";
        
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
            <h2 class=\"mb-0\">Gestion des commandes</h2>

            <form method=\"get\" class=\"d-flex gap-2\">
                <select name=\"statut\" class=\"form-select form-select-sm bg-dark text-light border-secondary\">
                    <option value=\"\">Tous les statuts</option>
                    <option value=\"en_attente\" ";
        // line 13
        yield ((((isset($context["statutCourant"]) || array_key_exists("statutCourant", $context) ? $context["statutCourant"] : (function () { throw new RuntimeError('Variable "statutCourant" does not exist.', 13, $this->source); })()) == "en_attente")) ? ("selected") : (""));
        yield ">En attente</option>
                    <option value=\"en_preparation\" ";
        // line 14
        yield ((((isset($context["statutCourant"]) || array_key_exists("statutCourant", $context) ? $context["statutCourant"] : (function () { throw new RuntimeError('Variable "statutCourant" does not exist.', 14, $this->source); })()) == "en_preparation")) ? ("selected") : (""));
        yield ">En préparation</option>
                    <option value=\"expediee\" ";
        // line 15
        yield ((((isset($context["statutCourant"]) || array_key_exists("statutCourant", $context) ? $context["statutCourant"] : (function () { throw new RuntimeError('Variable "statutCourant" does not exist.', 15, $this->source); })()) == "expediee")) ? ("selected") : (""));
        yield ">Expédiée</option>
                    <option value=\"livree\" ";
        // line 16
        yield ((((isset($context["statutCourant"]) || array_key_exists("statutCourant", $context) ? $context["statutCourant"] : (function () { throw new RuntimeError('Variable "statutCourant" does not exist.', 16, $this->source); })()) == "livree")) ? ("selected") : (""));
        yield ">Livrée</option>
                    <option value=\"annulee\" ";
        // line 17
        yield ((((isset($context["statutCourant"]) || array_key_exists("statutCourant", $context) ? $context["statutCourant"] : (function () { throw new RuntimeError('Variable "statutCourant" does not exist.', 17, $this->source); })()) == "annulee")) ? ("selected") : (""));
        yield ">Annulée</option>
                </select>
                <button class=\"btn btn-outline-light btn-sm\">Filtrer</button>
            </form>
        </div>

        ";
        // line 23
        if (Twig\Extension\CoreExtension::testEmpty((isset($context["commandes"]) || array_key_exists("commandes", $context) ? $context["commandes"] : (function () { throw new RuntimeError('Variable "commandes" does not exist.', 23, $this->source); })()))) {
            // line 24
            yield "            <p class=\"text-muted\">Aucune commande pour le moment.</p>
        ";
        } else {
            // line 26
            yield "            <div class=\"table-responsive\">
                <table class=\"table table-dark table-striped align-middle mb-0\">
                    <thead>
                    <tr>
                        <th>Réf</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Email</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th class=\"text-end\">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    ";
            // line 40
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["commandes"]) || array_key_exists("commandes", $context) ? $context["commandes"] : (function () { throw new RuntimeError('Variable "commandes" does not exist.', 40, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["commande"]) {
                // line 41
                yield "                        <tr>
                            <td>";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "reference", [], "any", false, false, false, 42), "html", null, true);
                yield "</td>
                            <td>";
                // line 43
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "createdAt", [], "any", false, false, false, 43), "d/m/Y H:i"), "html", null, true);
                yield "</td>
                            <td>";
                // line 44
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "clientNom", [], "any", false, false, false, 44), "html", null, true);
                yield "</td>
                            <td>";
                // line 45
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "clientEmail", [], "any", false, false, false, 45), "html", null, true);
                yield "</td>
                            <td>";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "total", [], "any", false, false, false, 46), 2, ",", " "), "html", null, true);
                yield " €</td>
                            <td>";
                // line 47
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statutLabel", [], "any", false, false, false, 47), "html", null, true);
                yield "</td>
                            <td class=\"text-end\">
                                <form method=\"post\"
                                      action=\"";
                // line 50
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_commande_statut", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "id", [], "any", false, false, false, 50)]), "html", null, true);
                yield "\"
                                      class=\"d-inline\">
                                    <select name=\"statut\"
                                            class=\"form-select form-select-sm d-inline-block w-auto\">
                                        <option value=\"en_attente\"
                                                ";
                // line 55
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", false, false, false, 55) == "en_attente")) ? ("selected") : (""));
                yield ">En attente</option>
                                        <option value=\"en_preparation\"
                                                ";
                // line 57
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", false, false, false, 57) == "en_preparation")) ? ("selected") : (""));
                yield ">En préparation</option>
                                        <option value=\"expediee\"
                                                ";
                // line 59
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", false, false, false, 59) == "expediee")) ? ("selected") : (""));
                yield ">Expédiée</option>
                                        <option value=\"livree\"
                                                ";
                // line 61
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", false, false, false, 61) == "livree")) ? ("selected") : (""));
                yield ">Livrée</option>
                                        <option value=\"annulee\"
                                                ";
                // line 63
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["commande"], "statut", [], "any", false, false, false, 63) == "annulee")) ? ("selected") : (""));
                yield ">Annulée</option>
                                    </select>
                                    <button class=\"btn btn-sm btn-gradient ms-1\">
                                        Mettre à jour
                                    </button>
                                </form>
                            </td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['commande'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 72
            yield "                    </tbody>
                </table>
            </div>
        ";
        }
        // line 76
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
        return "admin/commande/index.html.twig";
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
        return array (  238 => 76,  232 => 72,  217 => 63,  212 => 61,  207 => 59,  202 => 57,  197 => 55,  189 => 50,  183 => 47,  179 => 46,  175 => 45,  171 => 44,  167 => 43,  163 => 42,  160 => 41,  156 => 40,  140 => 26,  136 => 24,  134 => 23,  125 => 17,  121 => 16,  117 => 15,  113 => 14,  109 => 13,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Commandes | Admin{% endblock %}

{% block body %}
    <div class=\"card-glass p-4\">
        <div class=\"d-flex justify-content-between align-items-center mb-3\">
            <h2 class=\"mb-0\">Gestion des commandes</h2>

            <form method=\"get\" class=\"d-flex gap-2\">
                <select name=\"statut\" class=\"form-select form-select-sm bg-dark text-light border-secondary\">
                    <option value=\"\">Tous les statuts</option>
                    <option value=\"en_attente\" {{ statutCourant == 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value=\"en_preparation\" {{ statutCourant == 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                    <option value=\"expediee\" {{ statutCourant == 'expediee' ? 'selected' : '' }}>Expédiée</option>
                    <option value=\"livree\" {{ statutCourant == 'livree' ? 'selected' : '' }}>Livrée</option>
                    <option value=\"annulee\" {{ statutCourant == 'annulee' ? 'selected' : '' }}>Annulée</option>
                </select>
                <button class=\"btn btn-outline-light btn-sm\">Filtrer</button>
            </form>
        </div>

        {% if commandes is empty %}
            <p class=\"text-muted\">Aucune commande pour le moment.</p>
        {% else %}
            <div class=\"table-responsive\">
                <table class=\"table table-dark table-striped align-middle mb-0\">
                    <thead>
                    <tr>
                        <th>Réf</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Email</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th class=\"text-end\">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    {% for commande in commandes %}
                        <tr>
                            <td>{{ commande.reference }}</td>
                            <td>{{ commande.createdAt|date('d/m/Y H:i') }}</td>
                            <td>{{ commande.clientNom }}</td>
                            <td>{{ commande.clientEmail }}</td>
                            <td>{{ commande.total|number_format(2, ',', ' ') }} €</td>
                            <td>{{ commande.statutLabel }}</td>
                            <td class=\"text-end\">
                                <form method=\"post\"
                                      action=\"{{ path('admin_commande_statut', {id: commande.id}) }}\"
                                      class=\"d-inline\">
                                    <select name=\"statut\"
                                            class=\"form-select form-select-sm d-inline-block w-auto\">
                                        <option value=\"en_attente\"
                                                {{ commande.statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                        <option value=\"en_preparation\"
                                                {{ commande.statut == 'en_preparation' ? 'selected' : '' }}>En préparation</option>
                                        <option value=\"expediee\"
                                                {{ commande.statut == 'expediee' ? 'selected' : '' }}>Expédiée</option>
                                        <option value=\"livree\"
                                                {{ commande.statut == 'livree' ? 'selected' : '' }}>Livrée</option>
                                        <option value=\"annulee\"
                                                {{ commande.statut == 'annulee' ? 'selected' : '' }}>Annulée</option>
                                    </select>
                                    <button class=\"btn btn-sm btn-gradient ms-1\">
                                        Mettre à jour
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
", "admin/commande/index.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\admin\\commande\\index.html.twig");
    }
}
