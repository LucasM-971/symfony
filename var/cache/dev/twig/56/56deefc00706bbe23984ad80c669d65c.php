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

/* accueil.html.twig */
class __TwigTemplate_6e7c743d89e2e23685646c2aae10a341 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "accueil.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "accueil.html.twig"));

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

        yield "Accueil
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 6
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

        // line 7
        yield " <section class=\"about\">
        <div class=\"about-text\">
            <h2>YOUR PERSONAL BARBER SERVICE AT YOUR HOME</h2>
            <p>
                Nulla egestas sapien integer mi fermentum tellus tristique consequat pulvinar sagittis adipiscing egestas purus et mi tempus semper id vel prci eu magna in senectus sit eget justo
            </p>

            <ul>
                <li>
                    <h2>99<span style=\"color: #DEC7A6;\">%</span></h2>
                    <h3>CUSTOMER <br> SATISFACTION</h3>
                </li>
                <li>
                    <h2>10<span style=\"color: #DEC7A6;\">+</span></h2>
                    <h3>YEARS <br>OF EXPERIENCE</h3>
                </li>
            </ul>
        </div>

        <div class=\"about-image\">
            <img src=\"";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/Image.png"), "html", null, true);
        yield "\" alt=\"Barber Service\">
        </div>
    </section>

    <section class=\"services\" id=\"services\">
        <h2>BROWSE OUR SERVICES</h2>
        <p>Nulla egestas sapien integer mi fermentum tellus tristique consequat pulvinar sagittis adipiscing egestas purus et mi tempus semper id vel prci eu magna in senectus sit eget justo eget.</p>

        <div class=\"services-card\">
            <ul>
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/new-meeting?hide_gdpr_banner=1'});return false;\">
                    <img src=\"";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/Adult haircut img.png"), "html", null, true);
        yield "\" alt=\"Adult Haircut\">
                    <div class=\"service-content\">
                        <h3>Haircuts</h3>
                        <p>From classic cuts to modern styles, our barbers are skilled in a variety of haircut techniques to suit your preferences.</p>
                        <h3>30\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-clone?hide_gdpr_banner=1'});return false;\">
                    <img src=\"";
        // line 47
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/Barbershop.png"), "html", null, true);
        yield "\" alt=\"Barbershop Service\">
                    <div class=\"service-content\">
                        <h3>Shaves</h3>
                        <p>Experience a smooth and refreshing shave with our expert barbers, who use high-quality products for a comfortable finish.</p>
                        <h3>25\$</h3>
                    </div>
                </li>
                
                <li onclick=\"window.location.href='/services/beard.html'\">
                    <img src=\"";
        // line 56
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/Beard trim img.png"), "html", null, true);
        yield "\" alt=\"Beard Trim\">
                    <div class=\"service-content\">
                        <h3>Beard Trims</h3>
                        <p>Keep your beard looking sharp and well-groomed with our expert beard trimming and shaping services.</p>
                        <h3>20\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-haircut-clone-2?hide_gdpr_banner=1'});return false;\">
                    <img src=\"";
        // line 65
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/Kids haircut img.png"), "html", null, true);
        yield "\" alt=\"Kids Haircut\">
                    <div class=\"service-content\">
                        <h3>Hair Coloring</h3>
                        <p>Transform your look with our professional hair coloring services, tailored to your desired style.</p>
                        <h3>50\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-haircut-clone?hide_gdpr_banner=1'});return false;\">
                    <img src=\"";
        // line 74
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/Scalp moisturizing img.png"), "html", null, true);
        yield "\" alt=\"Scalp Moisturizing\">
                    <div class=\"service-content\">
                        <h3>Kids' Cuts</h3>
                        <p>Our friendly barbers specialize in kids' haircuts, ensuring a fun and comfortable experience for your little ones.</p>
                        <h3>20\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-haircut-clone-1?hide_gdpr_banner=1'});return false;\">
                    <img src=\"";
        // line 83
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/scalp.png"), "html", null, true);
        yield "\" alt=\"Scalp Treatment\">
                    <div class=\"service-content\">
                        <h3>Senior Discounts</h3>
                        <p>We offer special discounts for senior citizens, making our premium grooming services more accessible.</p>
                        <h3>15\$</h3>
                    </div>
                </li>
            </ul>
 
        </div>
    </section>

    <section class=\"why-choose-us\">
        <h2>WHY CHOOSE US?</h2>
        <p>Nulla egestas sapien integer mi fermentum tellus tristique consequat pulvinar sagittis adipiscing egestas purus et mi tempus semper id vel prci eu magna in senectus sit eget justo eget.</p>
        <ul>
            <li>
                <img src=\"";
        // line 100
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/licensed icon.png"), "html", null, true);
        yield "\" alt=\"Licensed\">
                <h1>Licensed and Insured</h1>
            </li>
            <li>
                <img src=\"";
        // line 104
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/trusted icon.png"), "html", null, true);
        yield "\" alt=\"Trusted\">
                <h1>Experienced Barbers</h1>
            </li>
            <li>
                <img src=\"";
        // line 108
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/masters icon.png"), "html", null, true);
        yield "\" alt=\"Masters\">
                <h1>Convenient Booking</h1>
            </li>
        </ul>
    </section>

    <section class=\"contact-section\" id=\"contact\">
        <h2>CONTACTEZ-NOUS</h2>
        <p>Une question ? Un rendez-vous particulier ? Envoyez-nous un message !</p>

        ";
        // line 118
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 118, $this->source); })()), "flashes", ["success"], "method", false, false, false, 118));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 119
            yield "            <div class=\"alert success\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 121
        yield "
        ";
        // line 122
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 122, $this->source); })()), "flashes", ["error"], "method", false, false, false, 122));
        foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
            // line 123
            yield "            <div class=\"alert error\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
            yield "</div>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 125
        yield "
        <form action=\"";
        // line 126
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_contact");
        yield "\" method=\"post\" class=\"contact-form\">
            <div class=\"form-group\">
                <input type=\"text\" name=\"nom\" placeholder=\"Votre nom *\" required>
            </div>
            
            <div class=\"form-group\">
                <input type=\"email\" name=\"email\" placeholder=\"Votre email *\" required>
            </div>
            
            
            <div class=\"form-group\">
                <textarea name=\"message\" placeholder=\"Votre message *\" rows=\"5\" required></textarea>
            </div>
            
            <button type=\"submit\" class=\"btn-submit\">Envoyer le message</button>
        </form>
    </section>

    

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
        return "accueil.html.twig";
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
        return array (  276 => 126,  273 => 125,  264 => 123,  260 => 122,  257 => 121,  248 => 119,  244 => 118,  231 => 108,  224 => 104,  217 => 100,  197 => 83,  185 => 74,  173 => 65,  161 => 56,  149 => 47,  137 => 38,  123 => 27,  101 => 7,  88 => 6,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"base.html.twig\" %}

{% block title %}Accueil
{% endblock %}

{% block body %}
 <section class=\"about\">
        <div class=\"about-text\">
            <h2>YOUR PERSONAL BARBER SERVICE AT YOUR HOME</h2>
            <p>
                Nulla egestas sapien integer mi fermentum tellus tristique consequat pulvinar sagittis adipiscing egestas purus et mi tempus semper id vel prci eu magna in senectus sit eget justo
            </p>

            <ul>
                <li>
                    <h2>99<span style=\"color: #DEC7A6;\">%</span></h2>
                    <h3>CUSTOMER <br> SATISFACTION</h3>
                </li>
                <li>
                    <h2>10<span style=\"color: #DEC7A6;\">+</span></h2>
                    <h3>YEARS <br>OF EXPERIENCE</h3>
                </li>
            </ul>
        </div>

        <div class=\"about-image\">
            <img src=\"{{ asset('img/Image.png') }}\" alt=\"Barber Service\">
        </div>
    </section>

    <section class=\"services\" id=\"services\">
        <h2>BROWSE OUR SERVICES</h2>
        <p>Nulla egestas sapien integer mi fermentum tellus tristique consequat pulvinar sagittis adipiscing egestas purus et mi tempus semper id vel prci eu magna in senectus sit eget justo eget.</p>

        <div class=\"services-card\">
            <ul>
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/new-meeting?hide_gdpr_banner=1'});return false;\">
                    <img src=\"{{ asset('img/Adult haircut img.png') }}\" alt=\"Adult Haircut\">
                    <div class=\"service-content\">
                        <h3>Haircuts</h3>
                        <p>From classic cuts to modern styles, our barbers are skilled in a variety of haircut techniques to suit your preferences.</p>
                        <h3>30\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-clone?hide_gdpr_banner=1'});return false;\">
                    <img src=\"{{ asset('img/Barbershop.png') }}\" alt=\"Barbershop Service\">
                    <div class=\"service-content\">
                        <h3>Shaves</h3>
                        <p>Experience a smooth and refreshing shave with our expert barbers, who use high-quality products for a comfortable finish.</p>
                        <h3>25\$</h3>
                    </div>
                </li>
                
                <li onclick=\"window.location.href='/services/beard.html'\">
                    <img src=\"{{ asset('img/Beard trim img.png') }}\" alt=\"Beard Trim\">
                    <div class=\"service-content\">
                        <h3>Beard Trims</h3>
                        <p>Keep your beard looking sharp and well-groomed with our expert beard trimming and shaping services.</p>
                        <h3>20\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-haircut-clone-2?hide_gdpr_banner=1'});return false;\">
                    <img src=\"{{ asset('img/Kids haircut img.png') }}\" alt=\"Kids Haircut\">
                    <div class=\"service-content\">
                        <h3>Hair Coloring</h3>
                        <p>Transform your look with our professional hair coloring services, tailored to your desired style.</p>
                        <h3>50\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-haircut-clone?hide_gdpr_banner=1'});return false;\">
                    <img src=\"{{ asset('img/Scalp moisturizing img.png') }}\" alt=\"Scalp Moisturizing\">
                    <div class=\"service-content\">
                        <h3>Kids' Cuts</h3>
                        <p>Our friendly barbers specialize in kids' haircuts, ensuring a fun and comfortable experience for your little ones.</p>
                        <h3>20\$</h3>
                    </div>
                </li>
                
                <li onclick=\"Calendly.initPopupWidget({url: 'https://calendly.com/layseflo/barbershop-haircut-clone-1?hide_gdpr_banner=1'});return false;\">
                    <img src=\"{{ asset('img/scalp.png') }}\" alt=\"Scalp Treatment\">
                    <div class=\"service-content\">
                        <h3>Senior Discounts</h3>
                        <p>We offer special discounts for senior citizens, making our premium grooming services more accessible.</p>
                        <h3>15\$</h3>
                    </div>
                </li>
            </ul>
 
        </div>
    </section>

    <section class=\"why-choose-us\">
        <h2>WHY CHOOSE US?</h2>
        <p>Nulla egestas sapien integer mi fermentum tellus tristique consequat pulvinar sagittis adipiscing egestas purus et mi tempus semper id vel prci eu magna in senectus sit eget justo eget.</p>
        <ul>
            <li>
                <img src=\"{{ asset('img/licensed icon.png') }}\" alt=\"Licensed\">
                <h1>Licensed and Insured</h1>
            </li>
            <li>
                <img src=\"{{ asset('img/trusted icon.png') }}\" alt=\"Trusted\">
                <h1>Experienced Barbers</h1>
            </li>
            <li>
                <img src=\"{{ asset('img/masters icon.png') }}\" alt=\"Masters\">
                <h1>Convenient Booking</h1>
            </li>
        </ul>
    </section>

    <section class=\"contact-section\" id=\"contact\">
        <h2>CONTACTEZ-NOUS</h2>
        <p>Une question ? Un rendez-vous particulier ? Envoyez-nous un message !</p>

        {% for message in app.flashes('success') %}
            <div class=\"alert success\">{{ message }}</div>
        {% endfor %}

        {% for message in app.flashes('error') %}
            <div class=\"alert error\">{{ message }}</div>
        {% endfor %}

        <form action=\"{{ path('app_contact') }}\" method=\"post\" class=\"contact-form\">
            <div class=\"form-group\">
                <input type=\"text\" name=\"nom\" placeholder=\"Votre nom *\" required>
            </div>
            
            <div class=\"form-group\">
                <input type=\"email\" name=\"email\" placeholder=\"Votre email *\" required>
            </div>
            
            
            <div class=\"form-group\">
                <textarea name=\"message\" placeholder=\"Votre message *\" rows=\"5\" required></textarea>
            </div>
            
            <button type=\"submit\" class=\"btn-submit\">Envoyer le message</button>
        </form>
    </section>

    

{% endblock %}
", "accueil.html.twig", "/Applications/MAMP/htdocs/projet symfony/b2dev1/templates/accueil.html.twig");
    }
}
