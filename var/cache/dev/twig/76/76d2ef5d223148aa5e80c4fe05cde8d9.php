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

/* front/commande/checkout.html.twig */
class __TwigTemplate_6f75e56ea4709734b1beb595d9904be9 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "front/commande/checkout.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "front/commande/checkout.html.twig"));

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

        yield "Validation de la commande | VapeShop";
        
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
        <div class=\"col-lg-7 mb-3\">
            <div class=\"card-glass p-4\">
                <h2 class=\"mb-3\">Informations de livraison</h2>

                ";
        // line 11
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 11, $this->source); })()), 'form_start');
        yield "
                <div class=\"mb-3\">
                    ";
        // line 13
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 13, $this->source); })()), "clientNom", [], "any", false, false, false, 13), 'label');
        yield "
                    ";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 14, $this->source); })()), "clientNom", [], "any", false, false, false, 14), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 15
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 15, $this->source); })()), "clientNom", [], "any", false, false, false, 15), 'errors');
        yield "
                </div>
                <div class=\"mb-3\">
                    ";
        // line 18
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 18, $this->source); })()), "clientEmail", [], "any", false, false, false, 18), 'label');
        yield "
                    ";
        // line 19
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 19, $this->source); })()), "clientEmail", [], "any", false, false, false, 19), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 20, $this->source); })()), "clientEmail", [], "any", false, false, false, 20), 'errors');
        yield "
                </div>
                <div class=\"mb-3\">
                    ";
        // line 23
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 23, $this->source); })()), "clientTelephone", [], "any", false, false, false, 23), 'label');
        yield "
                    ";
        // line 24
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 24, $this->source); })()), "clientTelephone", [], "any", false, false, false, 24), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 25, $this->source); })()), "clientTelephone", [], "any", false, false, false, 25), 'errors');
        yield "
                </div>
                <div class=\"mb-3\">
                    ";
        // line 28
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 28, $this->source); })()), "adresseLivraison", [], "any", false, false, false, 28), 'label');
        yield "
                    ";
        // line 29
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 29, $this->source); })()), "adresseLivraison", [], "any", false, false, false, 29), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 30, $this->source); })()), "adresseLivraison", [], "any", false, false, false, 30), 'errors');
        yield "
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">
                    Confirmer la commande
                </button>
                ";
        // line 36
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["checkoutForm"]) || array_key_exists("checkoutForm", $context) ? $context["checkoutForm"] : (function () { throw new RuntimeError('Variable "checkoutForm" does not exist.', 36, $this->source); })()), 'form_end');
        yield "
            </div>
        </div>

        <div class=\"col-lg-5\">
            <div class=\"card-glass p-4\">
                <h3 class=\"mb-3\">Récapitulatif du panier</h3>

                ";
        // line 44
        if ((($tmp = (isset($context["panier"]) || array_key_exists("panier", $context) ? $context["panier"] : (function () { throw new RuntimeError('Variable "panier" does not exist.', 44, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "                    <ul class=\"list-group mb-3\">
                        ";
            // line 46
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panier"]) || array_key_exists("panier", $context) ? $context["panier"] : (function () { throw new RuntimeError('Variable "panier" does not exist.', 46, $this->source); })()), "lignes", [], "any", false, false, false, 46));
            foreach ($context['_seq'] as $context["_key"] => $context["ligne"]) {
                // line 47
                yield "                            <li class=\"list-group-item bg-transparent text-light d-flex justify-content-between\">
                                <span>";
                // line 48
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["ligne"], "produit", [], "any", false, false, false, 48), "nom", [], "any", false, false, false, 48), "html", null, true);
                yield " × ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["ligne"], "quantite", [], "any", false, false, false, 48), "html", null, true);
                yield "</span>
                                <span>";
                // line 49
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["ligne"], "totalLigne", [], "any", false, false, false, 49), 2, ",", " "), "html", null, true);
                yield " €</span>
                            </li>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['ligne'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 52
            yield "                    </ul>
                    <div class=\"d-flex justify-content-between\">
                        <span class=\"fw-semibold\">Total :</span>
                        <span class=\"fw-bold text-info\">
                        ";
            // line 56
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["panier"]) || array_key_exists("panier", $context) ? $context["panier"] : (function () { throw new RuntimeError('Variable "panier" does not exist.', 56, $this->source); })()), "total", [], "any", false, false, false, 56), 2, ",", " "), "html", null, true);
            yield " €
                    </span>
                    </div>
                ";
        } else {
            // line 60
            yield "                    <p class=\"text-muted\">Panier introuvable.</p>
                ";
        }
        // line 62
        yield "            </div>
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
        return "front/commande/checkout.html.twig";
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
        return array (  226 => 62,  222 => 60,  215 => 56,  209 => 52,  200 => 49,  194 => 48,  191 => 47,  187 => 46,  184 => 45,  182 => 44,  171 => 36,  162 => 30,  158 => 29,  154 => 28,  148 => 25,  144 => 24,  140 => 23,  134 => 20,  130 => 19,  126 => 18,  120 => 15,  116 => 14,  112 => 13,  107 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Validation de la commande | VapeShop{% endblock %}

{% block body %}
    <div class=\"row\">
        <div class=\"col-lg-7 mb-3\">
            <div class=\"card-glass p-4\">
                <h2 class=\"mb-3\">Informations de livraison</h2>

                {{ form_start(checkoutForm) }}
                <div class=\"mb-3\">
                    {{ form_label(checkoutForm.clientNom) }}
                    {{ form_widget(checkoutForm.clientNom, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(checkoutForm.clientNom) }}
                </div>
                <div class=\"mb-3\">
                    {{ form_label(checkoutForm.clientEmail) }}
                    {{ form_widget(checkoutForm.clientEmail, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(checkoutForm.clientEmail) }}
                </div>
                <div class=\"mb-3\">
                    {{ form_label(checkoutForm.clientTelephone) }}
                    {{ form_widget(checkoutForm.clientTelephone, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(checkoutForm.clientTelephone) }}
                </div>
                <div class=\"mb-3\">
                    {{ form_label(checkoutForm.adresseLivraison) }}
                    {{ form_widget(checkoutForm.adresseLivraison, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(checkoutForm.adresseLivraison) }}
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">
                    Confirmer la commande
                </button>
                {{ form_end(checkoutForm) }}
            </div>
        </div>

        <div class=\"col-lg-5\">
            <div class=\"card-glass p-4\">
                <h3 class=\"mb-3\">Récapitulatif du panier</h3>

                {% if panier %}
                    <ul class=\"list-group mb-3\">
                        {% for ligne in panier.lignes %}
                            <li class=\"list-group-item bg-transparent text-light d-flex justify-content-between\">
                                <span>{{ ligne.produit.nom }} × {{ ligne.quantite }}</span>
                                <span>{{ ligne.totalLigne|number_format(2, ',', ' ') }} €</span>
                            </li>
                        {% endfor %}
                    </ul>
                    <div class=\"d-flex justify-content-between\">
                        <span class=\"fw-semibold\">Total :</span>
                        <span class=\"fw-bold text-info\">
                        {{ panier.total|number_format(2, ',', ' ') }} €
                    </span>
                    </div>
                {% else %}
                    <p class=\"text-muted\">Panier introuvable.</p>
                {% endif %}
            </div>
        </div>
    </div>
{% endblock %}
", "front/commande/checkout.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\front\\commande\\checkout.html.twig");
    }
}
