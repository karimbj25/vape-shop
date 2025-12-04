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

/* account/adresse_form.html.twig */
class __TwigTemplate_077098544ddcaf9f824a67b881522bca extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/adresse_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "account/adresse_form.html.twig"));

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
        yield " | VapeShop";
        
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
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 11, $this->source); })()), 'form_start');
        yield "
                <div class=\"mb-3\">
                    ";
        // line 13
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 13, $this->source); })()), "rue", [], "any", false, false, false, 13), 'label');
        yield "
                    ";
        // line 14
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 14, $this->source); })()), "rue", [], "any", false, false, false, 14), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 15
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 15, $this->source); })()), "rue", [], "any", false, false, false, 15), 'errors');
        yield "
                </div>
                <div class=\"row\">
                    <div class=\"col-md-6 mb-3\">
                        ";
        // line 19
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 19, $this->source); })()), "codePostal", [], "any", false, false, false, 19), 'label');
        yield "
                        ";
        // line 20
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 20, $this->source); })()), "codePostal", [], "any", false, false, false, 20), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 21
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 21, $this->source); })()), "codePostal", [], "any", false, false, false, 21), 'errors');
        yield "
                    </div>
                    <div class=\"col-md-6 mb-3\">
                        ";
        // line 24
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 24, $this->source); })()), "ville", [], "any", false, false, false, 24), 'label');
        yield "
                        ";
        // line 25
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 25, $this->source); })()), "ville", [], "any", false, false, false, 25), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                        ";
        // line 26
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 26, $this->source); })()), "ville", [], "any", false, false, false, 26), 'errors');
        yield "
                    </div>
                </div>
                <div class=\"mb-3\">
                    ";
        // line 30
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 30, $this->source); })()), "pays", [], "any", false, false, false, 30), 'label');
        yield "
                    ";
        // line 31
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 31, $this->source); })()), "pays", [], "any", false, false, false, 31), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 32
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 32, $this->source); })()), "pays", [], "any", false, false, false, 32), 'errors');
        yield "
                </div>
                <div class=\"mb-3\">
                    ";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 35, $this->source); })()), "telephone", [], "any", false, false, false, 35), 'label');
        yield "
                    ";
        // line 36
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 36, $this->source); })()), "telephone", [], "any", false, false, false, 36), 'widget', ["attr" => ["class" => "form-control"]]);
        yield "
                    ";
        // line 37
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 37, $this->source); })()), "telephone", [], "any", false, false, false, 37), 'errors');
        yield "
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">
                    Enregistrer
                </button>
                ";
        // line 43
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["adresseForm"]) || array_key_exists("adresseForm", $context) ? $context["adresseForm"] : (function () { throw new RuntimeError('Variable "adresseForm" does not exist.', 43, $this->source); })()), 'form_end');
        yield "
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
        return "account/adresse_form.html.twig";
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
        return array (  191 => 43,  182 => 37,  178 => 36,  174 => 35,  168 => 32,  164 => 31,  160 => 30,  153 => 26,  149 => 25,  145 => 24,  139 => 21,  135 => 20,  131 => 19,  124 => 15,  120 => 14,  116 => 13,  111 => 11,  106 => 9,  101 => 6,  88 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ title }} | VapeShop{% endblock %}

{% block body %}
    <div class=\"row justify-content-center\">
        <div class=\"col-md-6\">
            <div class=\"card-glass p-4\">
                <h2 class=\"mb-3\">{{ title }}</h2>

                {{ form_start(adresseForm) }}
                <div class=\"mb-3\">
                    {{ form_label(adresseForm.rue) }}
                    {{ form_widget(adresseForm.rue, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(adresseForm.rue) }}
                </div>
                <div class=\"row\">
                    <div class=\"col-md-6 mb-3\">
                        {{ form_label(adresseForm.codePostal) }}
                        {{ form_widget(adresseForm.codePostal, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(adresseForm.codePostal) }}
                    </div>
                    <div class=\"col-md-6 mb-3\">
                        {{ form_label(adresseForm.ville) }}
                        {{ form_widget(adresseForm.ville, {'attr': {'class': 'form-control'}}) }}
                        {{ form_errors(adresseForm.ville) }}
                    </div>
                </div>
                <div class=\"mb-3\">
                    {{ form_label(adresseForm.pays) }}
                    {{ form_widget(adresseForm.pays, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(adresseForm.pays) }}
                </div>
                <div class=\"mb-3\">
                    {{ form_label(adresseForm.telephone) }}
                    {{ form_widget(adresseForm.telephone, {'attr': {'class': 'form-control'}}) }}
                    {{ form_errors(adresseForm.telephone) }}
                </div>

                <button class=\"btn btn-gradient w-100 mt-2\">
                    Enregistrer
                </button>
                {{ form_end(adresseForm) }}
            </div>
        </div>
    </div>
{% endblock %}
", "account/adresse_form.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\account\\adresse_form.html.twig");
    }
}
