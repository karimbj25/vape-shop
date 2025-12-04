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

/* base.html.twig */
class __TwigTemplate_e82eef4238e910d9fb867676797381da extends Template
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

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 2
        yield "<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>";
        // line 6
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css\" rel=\"stylesheet\">

    <style>
        body {
            background: radial-gradient(circle at top, #1f2933 0, #020617 60%);
            color: #e5e7eb;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(15,23,42,0.95);
            backdrop-filter: blur(16px);
        }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .nav-link { color: #e5e7eb !important; }
        .nav-link:hover { color: #38bdf8 !important; }
        .app-container { padding-top: 80px; padding-bottom: 40px; }
        .card-glass {
            background: rgba(15,23,42,0.88);
            border-radius: 18px;
            border: 1px solid rgba(148,163,184,0.35);
            box-shadow: 0 18px 45px rgba(15,23,42,0.7);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            border: none;
            color: white;
            font-weight: 600;
        }
        .btn-gradient:hover { filter: brightness(1.1); }
        footer {
            border-top: 1px solid rgba(148,163,184,0.25);
            margin-top: 40px;
            padding-top: 20px;
            color: #9ca3af;
        }
    </style>

    ";
        // line 46
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 47
        yield "</head>
<body>
<nav class=\"navbar navbar-expand-lg fixed-top\">
    <div class=\"container\">
        ";
        // line 52
        yield "        <a class=\"navbar-brand text-light\" href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("front_produit_index");
        yield "\">
            VAPE<span class=\"text-info\">SHOP</span>
        </a>

        <button class=\"navbar-toggler text-light\" type=\"button\" data-bs-toggle=\"collapse\"
                data-bs-target=\"#mainNav\">☰</button>

        <div class=\"collapse navbar-collapse\" id=\"mainNav\">
            <ul class=\"navbar-nav me-auto\">
                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"";
        // line 62
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("front_produit_index");
        yield "\">Boutique</a>
                </li>

                ";
        // line 66
        yield "                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"#\">Contact</a>
                </li>

                ";
        // line 71
        yield "                ";
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN_SITE") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN_VENTE"))) {
            // line 72
            yield "                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Admin</a>
                    </li>
                ";
        }
        // line 76
        yield "            </ul>

            <ul class=\"navbar-nav ms-auto\">
                ";
        // line 79
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 79, $this->source); })()), "user", [], "any", false, false, false, 79)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 80
            yield "                    ";
            // line 81
            yield "                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">👤 ";
            // line 82
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 82, $this->source); })()), "user", [], "any", false, false, false, 82), "email", [], "any", false, false, false, 82), "html", null, true);
            yield "</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">🛒 Panier</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Déconnexion</a>
                    </li>
                ";
        } else {
            // line 91
            yield "                    ";
            // line 92
            yield "                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Connexion</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Inscription</a>
                    </li>
                ";
        }
        // line 99
        yield "            </ul>
        </div>
    </div>
</nav>

<main class=\"app-container container\">
    ";
        // line 105
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 105, $this->source); })()), "flashes", [], "any", false, false, false, 105));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 106
            yield "        <div class=\"alert alert-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true);
            yield "\">
            ";
            // line 107
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 108
                yield "                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 110
            yield "        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 112
        yield "
    ";
        // line 113
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 114
        yield "</main>

<footer class=\"container text-center small\">
    &copy; ";
        // line 117
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " VapeShop – 
</footer>

<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js\"></script>
";
        // line 121
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 122
        yield "</body>
</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 6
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

        yield "VapeShop";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 46
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 113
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

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 121
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  315 => 121,  293 => 113,  271 => 46,  248 => 6,  235 => 122,  233 => 121,  226 => 117,  221 => 114,  219 => 113,  216 => 112,  209 => 110,  200 => 108,  196 => 107,  191 => 106,  187 => 105,  179 => 99,  170 => 92,  168 => 91,  156 => 82,  153 => 81,  151 => 80,  149 => 79,  144 => 76,  138 => 72,  135 => 71,  129 => 66,  123 => 62,  109 => 52,  103 => 47,  101 => 46,  58 => 6,  52 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/base.html.twig #}
<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>{% block title %}VapeShop{% endblock %}</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css\" rel=\"stylesheet\">

    <style>
        body {
            background: radial-gradient(circle at top, #1f2933 0, #020617 60%);
            color: #e5e7eb;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(15,23,42,0.95);
            backdrop-filter: blur(16px);
        }
        .navbar-brand { font-weight: 700; letter-spacing: 1px; }
        .nav-link { color: #e5e7eb !important; }
        .nav-link:hover { color: #38bdf8 !important; }
        .app-container { padding-top: 80px; padding-bottom: 40px; }
        .card-glass {
            background: rgba(15,23,42,0.88);
            border-radius: 18px;
            border: 1px solid rgba(148,163,184,0.35);
            box-shadow: 0 18px 45px rgba(15,23,42,0.7);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            border: none;
            color: white;
            font-weight: 600;
        }
        .btn-gradient:hover { filter: brightness(1.1); }
        footer {
            border-top: 1px solid rgba(148,163,184,0.25);
            margin-top: 40px;
            padding-top: 20px;
            color: #9ca3af;
        }
    </style>

    {% block stylesheets %}{% endblock %}
</head>
<body>
<nav class=\"navbar navbar-expand-lg fixed-top\">
    <div class=\"container\">
        {# Logo → envoie vers la boutique (ta partie) #}
        <a class=\"navbar-brand text-light\" href=\"{{ path('front_produit_index') }}\">
            VAPE<span class=\"text-info\">SHOP</span>
        </a>

        <button class=\"navbar-toggler text-light\" type=\"button\" data-bs-toggle=\"collapse\"
                data-bs-target=\"#mainNav\">☰</button>

        <div class=\"collapse navbar-collapse\" id=\"mainNav\">
            <ul class=\"navbar-nav me-auto\">
                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"{{ path('front_produit_index') }}\">Boutique</a>
                </li>

                {# TODO: route Contact à créer plus tard #}
                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"#\">Contact</a>
                </li>

                {# TODO: route admin_dashboard quand la partie admin sera prête #}
                {% if is_granted('ROLE_ADMIN_SITE') or is_granted('ROLE_ADMIN_VENTE') %}
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Admin</a>
                    </li>
                {% endif %}
            </ul>

            <ul class=\"navbar-nav ms-auto\">
                {% if app.user %}
                    {# TODO: routes account / panier / logout à implémenter plus tard #}
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">👤 {{ app.user.email }}</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">🛒 Panier</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Déconnexion</a>
                    </li>
                {% else %}
                    {# TODO: routes login / register à implémenter plus tard #}
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Connexion</a>
                    </li>
                    <li class=\"nav-item\">
                        <a class=\"nav-link\" href=\"#\">Inscription</a>
                    </li>
                {% endif %}
            </ul>
        </div>
    </div>
</nav>

<main class=\"app-container container\">
    {% for label, messages in app.flashes %}
        <div class=\"alert alert-{{ label }}\">
            {% for message in messages %}
                {{ message }}
            {% endfor %}
        </div>
    {% endfor %}

    {% block body %}{% endblock %}
</main>

<footer class=\"container text-center small\">
    &copy; {{ \"now\"|date(\"Y\") }} VapeShop – 
</footer>

<script src=\"https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js\"></script>
{% block javascripts %}{% endblock %}
</body>
</html>
", "base.html.twig", "C:\\Users\\KARIM-PC\\Desktop\\projet sym\\vape-shop\\templates\\base.html.twig");
    }
}
