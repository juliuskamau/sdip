<?php  
    require_once('partials/header.php');
?>

<section class="top-banner">
    <img class="img-fluid" src="assets/images/faqs.jpg">
    <div class="page-titles">
        <h1>FAQs</h1>
        <ul class="list-unstyled d-flex">
            <li><a href="index.php">Home</a></li>
            <li>FAQs</li>
        </ul>
    </div>
</section>


<div class="titles my-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h3 class="sub-title"><i class="fa-solid fa-gear me-2"></i> Have a question</h3>
                <h2 class="title">Got a question? Get your answer</h2>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <div class="w-75 ms-auto">
                    <p>SDIP is a State Department under the Ministry of Investments, Trade and Industry. It was formed through Executive Order No. 1 of 2023. The State Department falls under the Ministry of Investments, Trade and Industry(MITI).</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="faq-section">
    <div class="container">
        <div class="accordion" id="accordionLeft">
            <div class="accordion-item" id="item-1">
                <h2 class="accordion-header" id="heading-1">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="true" aria-controls="collapse-1">
                    Who is State Department for Investment Promotion (SDIP)?
                </button>
                </h2>
                <div id="collapse-1" class="accordion-collapse collapse show" aria-labelledby="heading-1" data-bs-parent="#accordionLeft">
                    <div class="accordion-body">
                        SDIP is a State Department under the Ministry of Investments, Trade and Industry. It was formed through Executive Order No. 1 of 2023.
                    </div>
                </div>
            </div>

            <div class="accordion-item" id="item-2">
                <h2 class="accordion-header" id="heading-2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2">
                    What is the role of SDIP?
                </button>
                </h2>
                <div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="heading-2" data-bs-parent="#accordionLeft">
                    <div class="accordion-body">
                        SDIP facilitates investments, policy formulation, and coordination for sustainable economic growth.
                    </div>
                </div>
            </div>

            <div class="accordion-item" id="item-3">
                <h2 class="accordion-header" id="heading-3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3">
                    Which Parastatals are under SDIP?
                </button>
                </h2>
                <div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="heading-3" data-bs-parent="#accordionLeft">
                    <div class="accordion-body">
                        Key agencies include KenInvest, EPZA, and others promoting trade and enterprise.
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</section>

<?php 
    require_once('partials/footer.php');
?>