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
            'importmap' => [$this, 'block_importmap'],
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

    ";
        // line 10
        yield "    <style>
        :root {
            --bg-dark: #020617;
            --bg-card: rgba(15,23,42,0.96);
            --border-soft: rgba(148,163,184,0.4);
            --accent: #38bdf8;
            --accent-2: #6366f1;
            --text-main: #e5e7eb;
            --text-muted: #9ca3af;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif;
            background:
                    radial-gradient(circle at top, #1f2937 0, #020617 55%);
            color: var(--text-main);
            min-height: 100vh;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(18px);
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 32px;
            border-bottom: 1px solid rgba(148,163,184,0.3);
            background: linear-gradient(
                    90deg,
                    rgba(15,23,42,0.98),
                    rgba(15,23,42,0.92)
            );
            box-shadow: 0 10px 30px rgba(0,0,0,0.55);
        }

        .brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.08em;
            text-decoration: none;
            color: var(--text-main);
        }

        .brand span {
            color: var(--accent);
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 1rem;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            font-size: 0.95rem;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .nav-links a:hover {
            border-color: rgba(148,163,184,0.6);
            background: rgba(15,23,42,0.9);
            color: var(--accent);
        }

        .nav-links .pill-important {
            border-color: rgba(56,189,248,0.6);
            background: radial-gradient(circle at top left, rgba(56,189,248,0.2), transparent);
        }

        main.app-container {
            max-width: 1200px;
            margin: 32px auto 40px;
            padding: 0 16px 40px;
        }

        .card-glass {
            background: var(--bg-card);
            border-radius: 18px;
            border: 1px solid var(--border-soft);
            box-shadow:
                    0 24px 60px rgba(15,23,42,0.9),
                    0 0 0 1px rgba(15,23,42,0.9);
        }

        .btn-gradient {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0.55rem 1.1rem;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border: none;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, box-shadow 0.12s ease, filter 0.12s ease;
            box-shadow: 0 12px 30px rgba(37,99,235,0.55);
        }

        .btn-gradient:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 16px 38px rgba(37,99,235,0.8);
        }

        footer {
            max-width: 1200px;
            margin: 0 auto 24px;
            padding: 16px;
            border-top: 1px solid rgba(148,163,184,0.25);
            color: var(--text-muted);
            font-size: 0.8rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            .navbar {
                padding-inline: 16px;
            }
            .nav-links {
                gap: 0.4rem;
                font-size: 0.85rem;
            }
            .nav-links a {
                padding-inline: 8px;
            }
            main.app-container {
                margin-top: 24px;
            }
        }
    </style>

    ";
        // line 161
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 162
        yield "</head>
<body>
<header>
    <nav class=\"navbar\">
        ";
        // line 167
        yield "        <a class=\"brand\" href=\"#\">
            VAPE<span>SHOP</span>
        </a>

        <ul class=\"nav-links\">
            ";
        // line 173
        yield "            <li><a href=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_marque_index");
        yield "\" class=\"pill-important\">Marques</a></li>
            <li><a href=\"";
        // line 174
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_stock_index");
        yield "\">Stock</a></li>

            ";
        // line 177
        yield "        </ul>
    </nav>
</header>

<main class=\"app-container\">
    ";
        // line 182
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 182, $this->source); })()), "flashes", [], "any", false, false, false, 182));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 183
            yield "        <div class=\"alert alert-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true);
            yield "\">
            ";
            // line 184
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 185
                yield "                ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 187
            yield "        </div>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 189
        yield "
    ";
        // line 190
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 191
        yield "</main>

<footer>
    &copy; ";
        // line 194
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " VapeShop – Admin Marque & Stock (Binôme 3)
</footer>

";
        // line 197
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 200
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

        yield "VapeShop Admin";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 161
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

    // line 190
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

    // line 197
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

        // line 198
        yield "    ";
        yield from $this->unwrap()->yieldBlock('importmap', $context, $blocks);
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_importmap(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "importmap"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "importmap"));

        yield $this->env->getRuntime('Symfony\Bridge\Twig\Extension\ImportMapRuntime')->importmap("app");
        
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
        return array (  390 => 198,  377 => 197,  355 => 190,  333 => 161,  310 => 6,  297 => 200,  295 => 197,  289 => 194,  284 => 191,  282 => 190,  279 => 189,  272 => 187,  263 => 185,  259 => 184,  254 => 183,  250 => 182,  243 => 177,  238 => 174,  233 => 173,  226 => 167,  220 => 162,  218 => 161,  65 => 10,  59 => 6,  53 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# templates/base.html.twig - version Binôme 3 (Marque + Stock) #}
<!DOCTYPE html>
<html lang=\"fr\">
<head>
    <meta charset=\"UTF-8\">
    <title>{% block title %}VapeShop Admin{% endblock %}</title>
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">

    {# Styles globaux minimalistes mais jolis #}
    <style>
        :root {
            --bg-dark: #020617;
            --bg-card: rgba(15,23,42,0.96);
            --border-soft: rgba(148,163,184,0.4);
            --accent: #38bdf8;
            --accent-2: #6366f1;
            --text-main: #e5e7eb;
            --text-muted: #9ca3af;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif;
            background:
                    radial-gradient(circle at top, #1f2937 0, #020617 55%);
            color: var(--text-main);
            min-height: 100vh;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(18px);
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 32px;
            border-bottom: 1px solid rgba(148,163,184,0.3);
            background: linear-gradient(
                    90deg,
                    rgba(15,23,42,0.98),
                    rgba(15,23,42,0.92)
            );
            box-shadow: 0 10px 30px rgba(0,0,0,0.55);
        }

        .brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.08em;
            text-decoration: none;
            color: var(--text-main);
        }

        .brand span {
            color: var(--accent);
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 1rem;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            font-size: 0.95rem;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .nav-links a:hover {
            border-color: rgba(148,163,184,0.6);
            background: rgba(15,23,42,0.9);
            color: var(--accent);
        }

        .nav-links .pill-important {
            border-color: rgba(56,189,248,0.6);
            background: radial-gradient(circle at top left, rgba(56,189,248,0.2), transparent);
        }

        main.app-container {
            max-width: 1200px;
            margin: 32px auto 40px;
            padding: 0 16px 40px;
        }

        .card-glass {
            background: var(--bg-card);
            border-radius: 18px;
            border: 1px solid var(--border-soft);
            box-shadow:
                    0 24px 60px rgba(15,23,42,0.9),
                    0 0 0 1px rgba(15,23,42,0.9);
        }

        .btn-gradient {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0.55rem 1.1rem;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border: none;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.12s ease, box-shadow 0.12s ease, filter 0.12s ease;
            box-shadow: 0 12px 30px rgba(37,99,235,0.55);
        }

        .btn-gradient:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 16px 38px rgba(37,99,235,0.8);
        }

        footer {
            max-width: 1200px;
            margin: 0 auto 24px;
            padding: 16px;
            border-top: 1px solid rgba(148,163,184,0.25);
            color: var(--text-muted);
            font-size: 0.8rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            .navbar {
                padding-inline: 16px;
            }
            .nav-links {
                gap: 0.4rem;
                font-size: 0.85rem;
            }
            .nav-links a {
                padding-inline: 8px;
            }
            main.app-container {
                margin-top: 24px;
            }
        }
    </style>

    {% block stylesheets %}{% endblock %}
</head>
<body>
<header>
    <nav class=\"navbar\">
        {# Logo – pour binôme 3 : on reste simple, pas de dépendance login/register #}
        <a class=\"brand\" href=\"#\">
            VAPE<span>SHOP</span>
        </a>

        <ul class=\"nav-links\">
            {# Liens propres au Binôme 3 uniquement #}
            <li><a href=\"{{ path('admin_marque_index') }}\" class=\"pill-important\">Marques</a></li>
            <li><a href=\"{{ path('admin_stock_index') }}\">Stock</a></li>

            {# Pas de app_login / app_register ici, pour éviter les erreurs si Binôme 1 n'est pas mergé #}
        </ul>
    </nav>
</header>

<main class=\"app-container\">
    {% for label, messages in app.flashes %}
        <div class=\"alert alert-{{ label }}\">
            {% for message in messages %}
                {{ message }}
            {% endfor %}
        </div>
    {% endfor %}

    {% block body %}{% endblock %}
</main>

<footer>
    &copy; {{ \"now\"|date(\"Y\") }} VapeShop – Admin Marque & Stock (Binôme 3)
</footer>

{% block javascripts %}
    {% block importmap %}{{ importmap('app') }}{% endblock %}
{% endblock %}
</body>
</html>
", "base.html.twig", "C:\\xampp\\htdocs\\vape-shop\\templates\\base.html.twig");
    }
}
