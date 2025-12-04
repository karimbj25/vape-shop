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

/* admin/dashboard.html.twig */
class __TwigTemplate_3adb7ac0d4b589dbea97db9ee2b62ad6 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "admin/dashboard.html.twig"));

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

        yield "Dashboard Admin | VapeShop";
        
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
        yield "    <div style=\"
        background: rgba(15,23,42,0.9);
        border-radius: 16px;
        border: 1px solid rgba(148,163,184,0.4);
        padding: 24px;
        box-shadow: 0 18px 40px rgba(0,0,0,0.5);
    \">
        <h1 style=\"margin-top: 0; margin-bottom: 10px;\">Dashboard Administrateur</h1>
        <p style=\"color:#9ca3af; margin-bottom: 20px;\">
            Bonjour <strong>";
        // line 15
        yield ((CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 15, $this->source); })()), "prenom", [], "any", false, false, false, 15)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 15, $this->source); })()), "prenom", [], "any", false, false, false, 15), "html", null, true)) : ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["user"]) || array_key_exists("user", $context) ? $context["user"] : (function () { throw new RuntimeError('Variable "user" does not exist.', 15, $this->source); })()), "email", [], "any", false, false, false, 15), "html", null, true)));
        yield "</strong> 👋<br>
            Vous êtes connecté en tant que
            ";
        // line 17
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN_SITE")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 18
            yield "                <span style=\"color:#38bdf8; font-weight:bold;\">ADMINISTRATEUR DU SITE</span>
            ";
        } elseif ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN_VENTE")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "                <span style=\"color:#f97316; font-weight:bold;\">ADMINISTRATEUR DES VENTES</span>
            ";
        } else {
            // line 22
            yield "                <span>Utilisateur</span>
            ";
        }
        // line 24
        yield "        </p>

        <div style=\"display:flex; flex-wrap:wrap; gap:16px;\">

            <a href=\"";
        // line 28
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_account");
        yield "\"
               style=\"flex:1 1 200px; text-decoration:none; color:inherit;\">
                <div style=\"
                    padding:16px;
                    border-radius:12px;
                    background:rgba(15,23,42,0.95);
                    border:1px solid rgba(148,163,184,0.35);
                \">
                    <h3 style=\"margin-top:0;\">👤 Mon profil</h3>
                    <p style=\"color:#9ca3af; margin-bottom:0;\">
                        Voir vos informations personnelles.
                    </p>
                </div>
            </a>

            <a href=\"/admin/produit\"
               style=\"flex:1 1 200px; text-decoration:none; color:inherit;\">
                <div style=\"
                    padding:16px;
                    border-radius:12px;
                    background:rgba(15,23,42,0.95);
                    border:1px solid rgba(148,163,184,0.35);
                \">
                    <h3 style=\"margin-top:0;\">🛒 Gestion des produits</h3>
                    <p style=\"color:#9ca3af; margin-bottom:0;\">
                        Section gérée par le binôme Produits/Catégories.
                    </p>
                </div>
            </a>

            <a href=\"/admin/commande\"
               style=\"flex:1 1 200px; text-decoration:none; color:inherit;\">
                <div style=\"
                    padding:16px;
                    border-radius:12px;
                    background:rgba(15,23,42,0.95);
                    border:1px solid rgba(148,163,184,0.35);
                \">
                    <h3 style=\"margin-top:0;\">📦 Commandes</h3>
                    <p style=\"color:#9ca3af; margin-bottom:0;\">
                        Suivi des commandes (binôme commandes).
                    </p>
                </div>
            </a>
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
        return "admin/dashboard.html.twig";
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
        return array (  136 => 28,  130 => 24,  126 => 22,  122 => 20,  118 => 18,  116 => 17,  111 => 15,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Dashboard Admin | VapeShop{% endblock %}

{% block body %}
    <div style=\"
        background: rgba(15,23,42,0.9);
        border-radius: 16px;
        border: 1px solid rgba(148,163,184,0.4);
        padding: 24px;
        box-shadow: 0 18px 40px rgba(0,0,0,0.5);
    \">
        <h1 style=\"margin-top: 0; margin-bottom: 10px;\">Dashboard Administrateur</h1>
        <p style=\"color:#9ca3af; margin-bottom: 20px;\">
            Bonjour <strong>{{ user.prenom ?: user.email }}</strong> 👋<br>
            Vous êtes connecté en tant que
            {% if is_granted('ROLE_ADMIN_SITE') %}
                <span style=\"color:#38bdf8; font-weight:bold;\">ADMINISTRATEUR DU SITE</span>
            {% elseif is_granted('ROLE_ADMIN_VENTE') %}
                <span style=\"color:#f97316; font-weight:bold;\">ADMINISTRATEUR DES VENTES</span>
            {% else %}
                <span>Utilisateur</span>
            {% endif %}
        </p>

        <div style=\"display:flex; flex-wrap:wrap; gap:16px;\">

            <a href=\"{{ path('app_account') }}\"
               style=\"flex:1 1 200px; text-decoration:none; color:inherit;\">
                <div style=\"
                    padding:16px;
                    border-radius:12px;
                    background:rgba(15,23,42,0.95);
                    border:1px solid rgba(148,163,184,0.35);
                \">
                    <h3 style=\"margin-top:0;\">👤 Mon profil</h3>
                    <p style=\"color:#9ca3af; margin-bottom:0;\">
                        Voir vos informations personnelles.
                    </p>
                </div>
            </a>

            <a href=\"/admin/produit\"
               style=\"flex:1 1 200px; text-decoration:none; color:inherit;\">
                <div style=\"
                    padding:16px;
                    border-radius:12px;
                    background:rgba(15,23,42,0.95);
                    border:1px solid rgba(148,163,184,0.35);
                \">
                    <h3 style=\"margin-top:0;\">🛒 Gestion des produits</h3>
                    <p style=\"color:#9ca3af; margin-bottom:0;\">
                        Section gérée par le binôme Produits/Catégories.
                    </p>
                </div>
            </a>

            <a href=\"/admin/commande\"
               style=\"flex:1 1 200px; text-decoration:none; color:inherit;\">
                <div style=\"
                    padding:16px;
                    border-radius:12px;
                    background:rgba(15,23,42,0.95);
                    border:1px solid rgba(148,163,184,0.35);
                \">
                    <h3 style=\"margin-top:0;\">📦 Commandes</h3>
                    <p style=\"color:#9ca3af; margin-bottom:0;\">
                        Suivi des commandes (binôme commandes).
                    </p>
                </div>
            </a>
        </div>
    </div>
{% endblock %}
", "admin/dashboard.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\admin\\dashboard.html.twig");
    }
}
