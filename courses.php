<?php
  include('./dbConnection1.php');
  // Header Include from mainInclude 
  include('./mainInclude/header.php'); 
?>  
    <div class="container-fluid bg-dark"> <!-- Start Course Page Banner -->
      <div class="row">
        <img src="./image/skool1.jpg" alt="courses" style="height:500px; width:100%; object-fit:cover; box-shadow:10px;"/>
      </div> 
    </div> <!-- End Course Page Banner -->



    <div class="container mt-5" style="background-color:white;"  > <!-- Start All Course -->
      <h1 class="text-center">All Courses</h1>
      <div class="row mt-4"> <!-- Start All Course Row -->
      <?php
          $sql = "SELECT * FROM course";
          $result = $conn->query($sql);
          if($result->num_rows > 0){ 
            while($row = $result->fetch_assoc()){
              $course_id = $row['course_id'];
              echo ' 
                <div class="col-sm-4 mb-4">
                  <a href="coursedetails.php?course_id='.$course_id.'" class="btn" style="text-align: left; padding:0px;"><div class="card">
                    <img src="'.str_replace('..', '.', $row['course_img']).'" class="card-img-top" alt="Guitar" />
                    <div class="card-body">
                      <h5 class="card-title">'.$row['course_name'].'</h5>
                      <p class="card-text">'.$row['course_desc'].'</p>
                    </div>
                    <div class="card-footer">
              <a class="btn btn-primary text-white font-weight-bolder float-right" href="coursedetails.php?course_id='.$course_id.'">Enroll</a>
                    </div>
                  </div> </a>
                </div>
              ';
            }
          }
        ?> 
        </div><!-- End All Course Row -->   
      </div><!-- End All Course -->   


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>How It Works</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    :root{
      --text-primary:#0f172a;
      --text-secondary:#334155;
      --text-muted:#64748b;

      --accent-1:#ff7a7a;
      --accent-2:#7c7cff;

      --radius-lg:24px;
      --shadow-soft:0 20px 60px rgba(0,0,0,0.08);
      --ease:cubic-bezier(.19,1,.22,1);
    }

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:'Inter',system-ui,sans-serif;
    }

    body{
      background:
        radial-gradient(circle at top, #f7f9ff 0%, #eef2ff 35%, #ffffff 70%);
      color:var(--text-primary);
      overflow-x:hidden;
    }

    /* SECTION */
    .section{
      padding:120px 8%;
    }

    .section-title{
      text-align:center;
      font-size:2.8rem;
      font-weight:900;
      margin-bottom:60px;
      background:linear-gradient(90deg,var(--accent-1),var(--accent-2));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    /* GRID */
    .how-grid{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:36px;
      max-width:1200px;
      margin:0 auto;
    }

    @media(max-width:900px){
      .how-grid{
        grid-template-columns:1fr;
      }
    }

    /* CARD */
    .how-card{
      position:relative;
      padding:48px 40px;
      background:#ffffff;
      border-radius:var(--radius-lg);
      box-shadow:var(--shadow-soft);
      text-align:center;
      transition:transform .5s var(--ease), box-shadow .5s var(--ease);
    }

    .how-card:hover{
      transform:translateY(-10px);
      box-shadow:0 40px 120px rgba(0,0,0,0.12);
    }

    /* STEP NUMBER */
    .how-step{
      font-size:3rem;
      font-weight:900;
      opacity:.08;
      margin-bottom:10px;
      background:linear-gradient(90deg,var(--accent-1),var(--accent-2));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
    }

    .how-card h3{
      font-size:1.4rem;
      font-weight:800;
      margin-bottom:14px;
    }

    .how-card p{
      color:var(--text-secondary);
      line-height:1.7;
      font-size:1rem;
    }

    /* CONNECTOR LINE (DESKTOP ONLY) */
    @media(min-width:901px){
      .how-card:not(:last-child)::after{
        content:"";
        position:absolute;
        top:50%;
        right:-18px;
        width:36px;
        height:2px;
        background:linear-gradient(90deg,var(--accent-1),var(--accent-2));
        opacity:.35;
      }
    }
      
      .outcomes-grid{
  max-width:1000px;
  margin:0 auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:24px;
}

.outcome-card{
  background:linear-gradient(135deg,#eef2ff,#ffffff);
  border-radius:16px;
  padding:28px;
  font-weight:700;
  text-align:center;
  color:var(--text-primary);
  box-shadow:0 12px 40px rgba(0,0,0,0.05);
}

      .categories-grid{
  max-width:1000px;
  margin:0 auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:28px;
}

.category-card{
  padding:36px;
  border-radius:20px;
  background:#ffffff;
  text-align:center;
  font-size:1.1rem;
  font-weight:800;
  cursor:pointer;
  box-shadow:0 20px 60px rgba(0,0,0,0.06);
  transition:.4s var(--ease-smooth);
}

.category-card:hover{
  transform:translateY(-6px);
}

      .cta-box{
  max-width:900px;
  margin:0 auto;
  text-align:center;
  padding:80px 40px;
  border-radius:32px;
  background:linear-gradient(135deg,#eef2ff,#ffffff);
  box-shadow:0 40px 120px rgba(0,0,0,0.08);
}

.cta-box h2{
  font-size:2.6rem;
  font-weight:900;
  margin-bottom:16px;
}

.cta-box p{
  font-size:1.1rem;
  color:var(--text-secondary);
  margin-bottom:36px;
}

.cta-btn{
  display:inline-block;
  padding:18px 54px;
  border-radius:60px;
  background:linear-gradient(135deg,#ff7a7a,#7c7cff);
  color:#fff;
  font-weight:800;
  text-decoration:none;
}

      
      
  </style>
</head>

<body>

  <section class="section">
    <h2 class="section-title">How Learning Works</h2>

    <div class="how-grid">
      <div class="how-card">
        <div class="how-step">01</div>
        <h3>Choose a Path</h3>
        <p>
          Select  learning path around real skills and
          industry demand.
        </p>
      </div>

      <div class="how-card">
        <div class="how-step">02</div>
        <h3>Learn by Building</h3>
        <p>
          Gain hands-on experience through guided lessons and projects.
          
        </p>
      </div>

      <div class="how-card">
        <div class="how-step">03</div>
        <h3>Earn & Advance</h3>
        <p>
         Complete courses, earn PUSD rewards, and build proof of skills with real income.
        </p>
      </div>
    </div>
  </section>

    <section class="section outcomes-section">
  <h2 class="section-title">What You’ll Gain</h2>

  <div class="outcomes-grid">
    <div class="outcome-card">Real-world projects</div>
    <div class="outcome-card">Portfolio-ready skills</div>
    <div class="outcome-card">Structured learning paths</div>
    <div class="outcome-card">Industry-aligned curriculum</div>
    <div class="outcome-card">Career momentum</div>
    <div class="outcome-card">Long-term skill ownership</div>
  </div>
</section>

    <section class="section categories-section">
  <h2 class="section-title">Explore Categories</h2>

  <div class="categories-grid">
    <div class="category-card">Development</div>
    <div class="category-card">Design</div>
    <div class="category-card">AI & Data</div>
    <div class="category-card">Product</div>
    <div class="category-card">Web3</div>
    <div class="category-card">Business</div>
  </div>
</section>

    
    

    
  <script>
    // Optional: subtle entrance animation (safe, no flicker)
    const cards = document.querySelectorAll('.how-card');

    cards.forEach((card, i) => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(30px)';

      setTimeout(() => {
        card.style.transition = 'all .8s cubic-bezier(.19,1,.22,1)';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, 150 * i);
    });
  </script>

</body>
</html>



<?php 
  // Contact Us
  include('./contact.php'); 
?> 

<?php 
  // Footer Include from mainInclude 
  include('./mainInclude/footer.php'); 
?>  
