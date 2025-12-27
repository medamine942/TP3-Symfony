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

/* test/index.html.twig */
class __TwigTemplate_31d995ce753455159e3da6b0dde7b2b6 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "test/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "test/index.html.twig"));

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

        yield "Hello TestController!";
        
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
        yield "<!-- Product Page HTML -->
<div class=\"container my-5\">
<div class=\"row\">
    <div class=\"col-md-6\">
    <img src=\"https://images.pexels.com/photos/90946/pexels-photo-90946.jpeg?auto=compress&cs=tinysrgb&w=800\" class=\"img-fluid rounded\" alt=\"Product\">
    </div>

    <div class=\"col-md-6\">
    <h1 class=\"mb-3\">Premium Wireless Headphones</h1>
    <p class=\"text-muted fs-4 mb-3\">\$129.99</p>

    <p class=\"mb-4\">
        Experience superior sound quality with our premium wireless headphones.
        Features active noise cancellation, 30-hour battery life, and premium comfort padding.
    </p>

    <ul class=\"list-unstyled mb-4\">
        <li><strong>Brand:</strong> AudioTech</li>
        <li><strong>Color:</strong> Matte Black</li>
        <li><strong>Connectivity:</strong> Bluetooth 5.0</li>
        <li><strong>Battery Life:</strong> 30 hours</li>
    </ul>

    <form method=\"post\" action=\"/cart\">
        <div class=\"mb-3\">
        <label for=\"quantity\" class=\"form-label\">Quantity</label>
        <input type=\"number\" class=\"form-control\" id=\"quantity\" name=\"quantity\" value=\"1\" min=\"1\" max=\"10\" style=\"max-width: 100px;\">
        </div>

        <div class=\"mb-3\">
        <label for=\"color\" class=\"form-label\">Select Color</label>
        <select class=\"form-select\" id=\"color\" name=\"color\" style=\"max-width: 200px;\">
            <option value=\"black\">Matte Black</option>
            <option value=\"white\">Pearl White</option>
            <option value=\"silver\">Silver</option>
        </select>
        </div>

        <button type=\"submit\" class=\"btn btn-primary btn-lg\">Add to Cart</button>
    </form>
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
        return "test/index.html.twig";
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
        return array (  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Hello TestController!{% endblock %}

{% block body %}
<!-- Product Page HTML -->
<div class=\"container my-5\">
<div class=\"row\">
    <div class=\"col-md-6\">
    <img src=\"https://images.pexels.com/photos/90946/pexels-photo-90946.jpeg?auto=compress&cs=tinysrgb&w=800\" class=\"img-fluid rounded\" alt=\"Product\">
    </div>

    <div class=\"col-md-6\">
    <h1 class=\"mb-3\">Premium Wireless Headphones</h1>
    <p class=\"text-muted fs-4 mb-3\">\$129.99</p>

    <p class=\"mb-4\">
        Experience superior sound quality with our premium wireless headphones.
        Features active noise cancellation, 30-hour battery life, and premium comfort padding.
    </p>

    <ul class=\"list-unstyled mb-4\">
        <li><strong>Brand:</strong> AudioTech</li>
        <li><strong>Color:</strong> Matte Black</li>
        <li><strong>Connectivity:</strong> Bluetooth 5.0</li>
        <li><strong>Battery Life:</strong> 30 hours</li>
    </ul>

    <form method=\"post\" action=\"/cart\">
        <div class=\"mb-3\">
        <label for=\"quantity\" class=\"form-label\">Quantity</label>
        <input type=\"number\" class=\"form-control\" id=\"quantity\" name=\"quantity\" value=\"1\" min=\"1\" max=\"10\" style=\"max-width: 100px;\">
        </div>

        <div class=\"mb-3\">
        <label for=\"color\" class=\"form-label\">Select Color</label>
        <select class=\"form-select\" id=\"color\" name=\"color\" style=\"max-width: 200px;\">
            <option value=\"black\">Matte Black</option>
            <option value=\"white\">Pearl White</option>
            <option value=\"silver\">Silver</option>
        </select>
        </div>

        <button type=\"submit\" class=\"btn btn-primary btn-lg\">Add to Cart</button>
    </form>
    </div>
</div>
</div>

{% endblock %}
", "test/index.html.twig", "/var/www/html/templates/test/index.html.twig");
    }
}
