<?php
/* Template Name: Stakeholders Page */
get_header(); ?>

<main class="container">
    <h1>Our Stakeholders</h1>
    <p>MILCO works with various local and international organizations to support Lesotho businesses.</p>
    
    <ul class="stakeholder-list">
        <li>
            <a href="https://www.nul.ls" target="_blank">National University of Lesotho (NUL) Innovation Hub</a>
            <p>The founding body of MILCO, providing research and innovation support.</p>
        </li>
        <li>
            <a href="https://www.limkokwing.net/lesotho" target="_blank">Limkokwing University of Creative Technology</a>
            <p>Digital transformation and platform development partner.</p>
        </li>
        <li>
            <a href="https://www.gov.ls" target="_blank">Ministry of Small Business Development, Cooperatives and Marketing</a>
            <p>Government partner supporting local cooperatives.</p>
        </li>
    </ul>
</main>

<style>
.stakeholder-list {
    list-style: none;
    padding: 0;
}
.stakeholder-list li {
    margin-bottom: 20px;
    padding: 15px;
    background: #fff;
    border-left: 5px solid #2e7d32;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.stakeholder-list a {
    font-weight: bold;
    color: #2e7d32;
    text-decoration: none;
    font-size: 1.2rem;
}
</style>

<?php get_footer(); ?>
