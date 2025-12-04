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

/* front/produit/index.html.twig */
class __TwigTemplate_d1bb2c3c7746416e69ec39022271766d extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "front/produit/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "front/produit/index.html.twig"));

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

        yield "Boutique | VapeShop";
        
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
        yield "<div class=\"row mb-4\">
    <div class=\"col-md-3 mb-3\">
        <div class=\"card-glass p-3 h-100\">
            <h5 class=\"mb-3\">Filtres</h5>
            <form method=\"get\">
                <div class=\"mb-3\">
                    <label class=\"form-label\">Recherche</label>
                    <input type=\"text\" name=\"q\" value=\"";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["search"]) || array_key_exists("search", $context) ? $context["search"] : (function () { throw new RuntimeError('Variable "search" does not exist.', 13, $this->source); })()), "html", null, true);
        yield "\" class=\"form-control\"
                           placeholder=\"Nom ou description\">
                </div>

                <div class=\"mb-3\">
                    <label class=\"form-label\">Catégorie</label>
                    <select name=\"categorie\" class=\"form-select\">
                        <option value=\"\">Toutes</option>
                        ";
        // line 21
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["categories"]) || array_key_exists("categories", $context) ? $context["categories"] : (function () { throw new RuntimeError('Variable "categories" does not exist.', 21, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["cat"]) {
            // line 22
            yield "                        <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "id", [], "any", false, false, false, 22), "html", null, true);
            yield "\"
                                ";
            // line 23
            yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 23, $this->source); })()), "request", [], "any", false, false, false, 23), "get", ["categorie"], "method", false, false, false, 23) == CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "id", [], "any", false, false, false, 23))) ? ("selected") : (""));
            yield ">
                        ";
            // line 24
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cat"], "nom", [], "any", false, false, false, 24), "html", null, true);
            yield "
                        </option>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cat'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 27
        yield "                    </select>
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">Filtrer</button>
            </form>
        </div>
    </div>

    <div class=\"col-md-9\">
        <h2 class=\"mb-3\">Boutique</h2>
        <p class=\"text-muted mb-4\">Découvrez nos liquides, vapes et accessoires.</p>

        <div class=\"row g-4\">
            ";
        // line 40
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["produits"]) || array_key_exists("produits", $context) ? $context["produits"] : (function () { throw new RuntimeError('Variable "produits" does not exist.', 40, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["produit"]) {
            // line 41
            yield "            <div class=\"col-md-4\">
                <div class=\"card-glass p-3 h-100 d-flex flex-column\">
                    <div class=\"mb-3 text-center\">
                        ";
            // line 44
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "image", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 45
                yield "                        <img src=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(("uploads/produits/" . CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "image", [], "any", false, false, false, 45))), "html", null, true);
                yield "\"
                             alt=\"";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "nom", [], "any", false, false, false, 46), "html", null, true);
                yield "\" class=\"img-fluid rounded\">
                        ";
            } else {
                // line 48
                yield "                        <div class=\"bg-dark rounded py-5 text-center text-muted small\">
                            Image bientôt disponible
                        </div>
                        ";
            }
            // line 52
            yield "                    </div>
                    <h5 class=\"mb-1\">";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "nom", [], "any", false, false, false, 53), "html", null, true);
            yield "</h5>
                    <p class=\"text-muted small mb-1\">
                        ";
            // line 55
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "categorie", [], "any", false, false, false, 55), "nom", [], "any", false, false, false, 55), "html", null, true);
            yield "
                    </p>
                    <p class=\"text-info fw-bold mb-1\">";
            // line 57
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "prix", [], "any", false, false, false, 57), "html", null, true);
            yield " TND</p>
                    ";
            // line 58
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "nicotine", [], "any", false, false, false, 58)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 59
                yield "                    <span class=\"badge bg-secondary mb-2\">Nicotine ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "nicotine", [], "any", false, false, false, 59), "html", null, true);
                yield "</span>
                    ";
            }
            // line 61
            yield "
                    <div class=\"mt-auto d-flex justify-content-between\">
                        <a href=\"";
            // line 63
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("front_produit_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["produit"], "id", [], "any", false, false, false, 63)]), "html", null, true);
            yield "\"
                           class=\"btn btn-sm btn-outline-light\">
                            Détails
                        </a>
                        <a href=\"#\" class=\"btn btn-sm btn-gradient disabled\">
                            🛒 Ajouter (à connecter plus tard)
                        </a>
                    </div>
                </div>
            </div>
            ";
            $context['_iterated'] = true;
        }
        // line 73
        if (!$context['_iterated']) {
            // line 74
            yield "            <p class=\"text-muted\">Aucun produit trouvé.</p>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['produit'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 76
        yield "        </div>
    </div>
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
        return "front/produit/index.html.twig";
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
        return array (  238 => 76,  231 => 74,  229 => 73,  214 => 63,  210 => 61,  204 => 59,  202 => 58,  198 => 57,  193 => 55,  188 => 53,  185 => 52,  179 => 48,  174 => 46,  169 => 45,  167 => 44,  162 => 41,  157 => 40,  142 => 27,  133 => 24,  129 => 23,  124 => 22,  120 => 21,  109 => 13,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Boutique | VapeShop{% endblock %}

{% block body %}
<div class=\"row mb-4\">
    <div class=\"col-md-3 mb-3\">
        <div class=\"card-glass p-3 h-100\">
            <h5 class=\"mb-3\">Filtres</h5>
            <form method=\"get\">
                <div class=\"mb-3\">
                    <label class=\"form-label\">Recherche</label>
                    <input type=\"text\" name=\"q\" value=\"{{ search }}\" class=\"form-control\"
                           placeholder=\"Nom ou description\">
                </div>

                <div class=\"mb-3\">
                    <label class=\"form-label\">Catégorie</label>
                    <select name=\"categorie\" class=\"form-select\">
                        <option value=\"\">Toutes</option>
                        {% for cat in categories %}
                        <option value=\"{{ cat.id }}\"
                                {{ app.request.get('categorie') == cat.id ? 'selected' : '' }}>
                        {{ cat.nom }}
                        </option>
                        {% endfor %}
                    </select>
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">Filtrer</button>
            </form>
        </div>
    </div>

    <div class=\"col-md-9\">
        <h2 class=\"mb-3\">Boutique</h2>
        <p class=\"text-muted mb-4\">Découvrez nos liquides, vapes et accessoires.</p>

        <div class=\"row g-4\">
            {% for produit in produits %}
            <div class=\"col-md-4\">
                <div class=\"card-glass p-3 h-100 d-flex flex-column\">
                    <div class=\"mb-3 text-center\">
                        {% if produit.image %}
                        <img src=\"{{ asset('uploads/produits/' ~ produit.image) }}\"
                             alt=\"{{ produit.nom }}\" class=\"img-fluid rounded\">
                        {% else %}
                        <div class=\"bg-dark rounded py-5 text-center text-muted small\">
                            Image bientôt disponible
                        </div>
                        {% endif %}
                    </div>
                    <h5 class=\"mb-1\">{{ produit.nom }}</h5>
                    <p class=\"text-muted small mb-1\">
                        {{ produit.categorie.nom }}
                    </p>
                    <p class=\"text-info fw-bold mb-1\">{{ produit.prix }} TND</p>
                    {% if produit.nicotine %}
                    <span class=\"badge bg-secondary mb-2\">Nicotine {{ produit.nicotine }}</span>
                    {% endif %}

                    <div class=\"mt-auto d-flex justify-content-between\">
                        <a href=\"{{ path('front_produit_show', {id: produit.id}) }}\"
                           class=\"btn btn-sm btn-outline-light\">
                            Détails
                        </a>
                        <a href=\"#\" class=\"btn btn-sm btn-gradient disabled\">
                            🛒 Ajouter (à connecter plus tard)
                        </a>
                    </div>
                </div>
            </div>
            {% else %}
            <p class=\"text-muted\">Aucun produit trouvé.</p>
            {% endfor %}
        </div>
    </div>
</div>
{% endblock %}
", "front/produit/index.html.twig", "C:\\Users\\KARIM-PC\\Desktop\\projet sym\\vape-shop\\templates\\front\\produit\\index.html.twig");
    }
}
