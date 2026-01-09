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

/* user_panel/panel.html.twig */
class __TwigTemplate_a16a7251ffc2d3a415031ea3823b0e48 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user_panel/panel.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "user_panel/panel.html.twig"));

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

        yield "Mon compte";
        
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
        yield "<style>
\t.panel { max-width: 520px; margin: 24px auto; padding: 16px; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; }
\t.panel h1 { font-size: 22px; font-weight: 700; margin-bottom: 12px; }
\t.row { display: flex; flex-direction: column; gap: 6px; margin: 10px 0; }
\t.row label { font-size: 14px; color: #374151; }
\t.row input { padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; }
\t.actions { display: flex; gap: 10px; align-items: center; margin-top: 14px; flex-wrap: wrap; }
\t.btn { padding: 10px 12px; border-radius: 8px; border: 1px solid #111827; background: #111827; color: #fff; text-decoration: none; cursor: pointer; }
\t.btn-danger { border-color: #b91c1c; background: #b91c1c; }
\t.btn-link { border: 0; background: transparent; color: #111827; text-decoration: underline; padding: 0; }
\t.flash { padding: 10px 12px; border-radius: 8px; margin: 10px 0; }
\t.flash-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
\t.flash-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
</style>

<div class=\"panel\">
\t<h1>Mon compte</h1>

\t";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 24, $this->source); })()), "flashes", ["success"], "method", false, false, false, 24));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 25
            yield "\t\t<div class=\"flash flash-success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 27
        yield "\t";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 27, $this->source); })()), "flashes", ["error"], "method", false, false, false, 27));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 28
            yield "\t\t<div class=\"flash flash-error\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        yield "
\t<p style=\"margin: 0 0 12px; color:#374151;\">
\t\tConnecté en tant que <strong>";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 32, $this->source); })()), "user", [], "any", false, false, false, 32), "userIdentifier", [], "any", false, false, false, 32), "html", null, true);
        yield "</strong>
\t</p>

\t<form method=\"post\" action=\"";
        // line 35
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_user_panel_edit");
        yield "\">
\t\t<input type=\"hidden\" name=\"_token\" value=\"";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("user_panel_edit"), "html", null, true);
        yield "\">

\t\t<div class=\"row\">
\t\t\t<label for=\"nom\">Nom</label>
\t\t\t<input id=\"nom\" name=\"nom\" type=\"text\" value=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 40), "nom", [], "any", true, true, false, 40)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 40, $this->source); })()), "user", [], "any", false, false, false, 40), "nom", [], "any", false, false, false, 40), "")) : ("")), "html", null, true);
        yield "\" required>
\t\t</div>

\t\t<div class=\"row\">
\t\t\t<label for=\"email\">Email</label>
\t\t\t<input id=\"email\" name=\"email\" type=\"email\" value=\"";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, true, false, 45), "email", [], "any", true, true, false, 45)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 45, $this->source); })()), "user", [], "any", false, false, false, 45), "email", [], "any", false, false, false, 45), "")) : ("")), "html", null, true);
        yield "\" required>
\t\t</div>

\t\t<div class=\"row\">
\t\t\t<label for=\"plainPassword\">Nouveau mot de passe (optionnel)</label>
\t\t\t<input id=\"plainPassword\" name=\"plainPassword\" type=\"password\" autocomplete=\"new-password\" placeholder=\"Laisse vide si tu ne changes pas\">
\t\t</div>

\t\t<div class=\"actions\">
\t\t\t<button class=\"btn\" type=\"submit\">Enregistrer</button>
\t\t\t<a class=\"btn-link\" href=\"";
        // line 55
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\">Se déconnecter</a>
\t\t</div>
\t</form>

\t<hr style=\"margin: 18px 0; border: 0; border-top: 1px solid #e5e7eb;\">

\t<form method=\"post\" action=\"";
        // line 61
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_user_panel_delete");
        yield "\" onsubmit=\"return confirm('Supprimer ton compte ? Cette action est définitive.');\">
\t\t<input type=\"hidden\" name=\"_token\" value=\"";
        // line 62
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("user_panel_delete"), "html", null, true);
        yield "\">
\t\t<button class=\"btn btn-danger\" type=\"submit\">Supprimer mon compte</button>
\t</form>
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
        return "user_panel/panel.html.twig";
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
        return array (  202 => 62,  198 => 61,  189 => 55,  176 => 45,  168 => 40,  161 => 36,  157 => 35,  151 => 32,  147 => 30,  138 => 28,  133 => 27,  124 => 25,  120 => 24,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Mon compte{% endblock %}

{% block body %}
<style>
\t.panel { max-width: 520px; margin: 24px auto; padding: 16px; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; }
\t.panel h1 { font-size: 22px; font-weight: 700; margin-bottom: 12px; }
\t.row { display: flex; flex-direction: column; gap: 6px; margin: 10px 0; }
\t.row label { font-size: 14px; color: #374151; }
\t.row input { padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; }
\t.actions { display: flex; gap: 10px; align-items: center; margin-top: 14px; flex-wrap: wrap; }
\t.btn { padding: 10px 12px; border-radius: 8px; border: 1px solid #111827; background: #111827; color: #fff; text-decoration: none; cursor: pointer; }
\t.btn-danger { border-color: #b91c1c; background: #b91c1c; }
\t.btn-link { border: 0; background: transparent; color: #111827; text-decoration: underline; padding: 0; }
\t.flash { padding: 10px 12px; border-radius: 8px; margin: 10px 0; }
\t.flash-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
\t.flash-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
</style>

<div class=\"panel\">
\t<h1>Mon compte</h1>

\t{% for message in app.flashes('success') %}
\t\t<div class=\"flash flash-success\">{{ message }}</div>
\t{% endfor %}
\t{% for message in app.flashes('error') %}
\t\t<div class=\"flash flash-error\">{{ message }}</div>
\t{% endfor %}

\t<p style=\"margin: 0 0 12px; color:#374151;\">
\t\tConnecté en tant que <strong>{{ app.user.userIdentifier }}</strong>
\t</p>

\t<form method=\"post\" action=\"{{ path('app_user_panel_edit') }}\">
\t\t<input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('user_panel_edit') }}\">

\t\t<div class=\"row\">
\t\t\t<label for=\"nom\">Nom</label>
\t\t\t<input id=\"nom\" name=\"nom\" type=\"text\" value=\"{{ app.user.nom|default('') }}\" required>
\t\t</div>

\t\t<div class=\"row\">
\t\t\t<label for=\"email\">Email</label>
\t\t\t<input id=\"email\" name=\"email\" type=\"email\" value=\"{{ app.user.email|default('') }}\" required>
\t\t</div>

\t\t<div class=\"row\">
\t\t\t<label for=\"plainPassword\">Nouveau mot de passe (optionnel)</label>
\t\t\t<input id=\"plainPassword\" name=\"plainPassword\" type=\"password\" autocomplete=\"new-password\" placeholder=\"Laisse vide si tu ne changes pas\">
\t\t</div>

\t\t<div class=\"actions\">
\t\t\t<button class=\"btn\" type=\"submit\">Enregistrer</button>
\t\t\t<a class=\"btn-link\" href=\"{{ path('app_logout') }}\">Se déconnecter</a>
\t\t</div>
\t</form>

\t<hr style=\"margin: 18px 0; border: 0; border-top: 1px solid #e5e7eb;\">

\t<form method=\"post\" action=\"{{ path('app_user_panel_delete') }}\" onsubmit=\"return confirm('Supprimer ton compte ? Cette action est définitive.');\">
\t\t<input type=\"hidden\" name=\"_token\" value=\"{{ csrf_token('user_panel_delete') }}\">
\t\t<button class=\"btn btn-danger\" type=\"submit\">Supprimer mon compte</button>
\t</form>
</div>
{% endblock %}

", "user_panel/panel.html.twig", "/Applications/MAMP/htdocs/projet symfony/b2dev1/templates/user_panel/panel.html.twig");
    }
}
