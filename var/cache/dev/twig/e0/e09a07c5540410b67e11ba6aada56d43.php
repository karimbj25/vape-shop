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

/* admin/marque/form.html.twig */
class __TwigTemplate_3381ef6fb272b4c25f14ea0a9678fc65 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/marque/form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/marque/form.html.twig"));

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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 3, $this->source); })()), "html", null, true);
        yield " | Marques";
        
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
        yield "    <div class=\"row justify-content-center\">
        <div class=\"col-md-6\">
            <div class=\"card-glass p-4\">
                <h2 class=\"mb-3\">";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["title"]) || array_key_exists("title", $context) ? $context["title"] : (function () { throw new RuntimeError('Variable "title" does not exist.', 9, $this->source); })()), "html", null, true);
        yield "</h2>

                ";
        // line 11
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 11, $this->source); })()), 'form_start');
        yield "
                <div class=\"mb-3\">
                    ";
        // line 13
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 13, $this->source); })()), "nom", [], "any", false, false, false, 13), 'label');
        yield "
                    ";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 14, $this->source); })()), "nom", [], "any", false, false, false, 14), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 15
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 15, $this->source); })()), "nom", [], "any", false, false, false, 15), 'errors');
        yield "
                </div>

                <div class=\"mb-3\">
                    ";
        // line 19
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 19, $this->source); })()), "paysOrigine", [], "any", false, false, false, 19), 'label');
        yield "
                    ";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 20, $this->source); })()), "paysOrigine", [], "any", false, false, false, 20), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 21
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 21, $this->source); })()), "paysOrigine", [], "any", false, false, false, 21), 'errors');
        yield "
                </div>

                <div class=\"mb-3\">
                    ";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 25, $this->source); })()), "siteWeb", [], "any", false, false, false, 25), 'label');
        yield "
                    ";
        // line 26
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 26, $this->source); })()), "siteWeb", [], "any", false, false, false, 26), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 27
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 27, $this->source); })()), "siteWeb", [], "any", false, false, false, 27), 'errors');
        yield "
                </div>

                <div class=\"form-check mb-3\">
                    ";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 31, $this->source); })()), "active", [], "any", false, false, false, 31), 'widget', ["attr" => ["class" => "form-check-input"]]);
        yield "
                    ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 32, $this->source); })()), "active", [], "any", false, false, false, 32), 'label', ["label_attr" => ["class" => "form-check-label"]]);
        yield "
                    ";
        // line 33
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 33, $this->source); })()), "active", [], "any", false, false, false, 33), 'errors');
        yield "
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">
                    Enregistrer
                </button>
                ";
        // line 39
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["marqueForm"]) || array_key_exists("marqueForm", $context) ? $context["marqueForm"] : (function () { throw new RuntimeError('Variable "marqueForm" does not exist.', 39, $this->source); })()), 'form_end');
        yield "

                <a href=\"";
        // line 41
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_marque_index");
        yield "\" class=\"btn btn-outline-light w-100 mt-3\">
                    ⬅ Retour à la liste
                </a>
            </div>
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
        return "admin/marque/form.html.twig";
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
        return array (  183 => 41,  178 => 39,  169 => 33,  165 => 32,  161 => 31,  154 => 27,  150 => 26,  146 => 25,  139 => 21,  135 => 20,  131 => 19,  124 => 15,  120 => 14,  116 => 13,  111 => 11,  106 => 9,  101 => 6,  88 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ title }} | Marques{% endblock %}

{% block body %}
    <div class=\"row justify-content-center\">
        <div class=\"col-md-6\">
            <div class=\"card-glass p-4\">
                <h2 class=\"mb-3\">{{ title }}</h2>

                {{ form_start(marqueForm) }}
                <div class=\"mb-3\">
                    {{ form_label(marqueForm.nom) }}
                    {{ form_widget(marqueForm.nom, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(marqueForm.nom) }}
                </div>

                <div class=\"mb-3\">
                    {{ form_label(marqueForm.paysOrigine) }}
                    {{ form_widget(marqueForm.paysOrigine, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(marqueForm.paysOrigine) }}
                </div>

                <div class=\"mb-3\">
                    {{ form_label(marqueForm.siteWeb) }}
                    {{ form_widget(marqueForm.siteWeb, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(marqueForm.siteWeb) }}
                </div>

                <div class=\"form-check mb-3\">
                    {{ form_widget(marqueForm.active, {'attr': {'class': 'form-check-input'}}) }}
                    {{ form_label(marqueForm.active, null, {'label_attr': {'class': 'form-check-label'}}) }}
                    {{ form_errors(marqueForm.active) }}
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">
                    Enregistrer
                </button>
                {{ form_end(marqueForm) }}

                <a href=\"{{ path('admin_marque_index') }}\" class=\"btn btn-outline-light w-100 mt-3\">
                    ⬅ Retour à la liste
                </a>
            </div>
        </div>
    </div>
{% endblock %}
", "admin/marque/form.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\admin\\marque\\form.html.twig");
    }
}
