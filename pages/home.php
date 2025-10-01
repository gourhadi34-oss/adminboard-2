<?php $title = "Deshboard" ?>
<div style="margin-top: 50px;" class="card-container">
  <!-- Card 1 -->
  <div class="welcome-box">
    <p>Total Product</p>
    <h1>854</h1>
    <p>Increased By 20%</p>
    <div class="cart-icon" style="background-color: blueviolet;">
      <i class="ri-shopping-cart-fill"></i>
    </div>
  </div>

  <!-- Card 2 -->
  <div class="welcome-box">
    <p>Total Users</p>
    <h1>1,245</h1>
    <p>Increased By 15%</p>
    <div class="cart-icon" style="background-color: seagreen;">
      <i class="ri-user-3-fill"></i>
    </div>
  </div>

  <!-- Card 3 -->
  <div class="welcome-box">
    <p>Total Orders</p>
    <h1>672</h1>
    <p>Increased By 12%</p>
    <div class="cart-icon" style="background-color: tomato;">
      <i class="ri-shopping-bag-fill"></i>
    </div>
  </div>
</div>
  <!-- Main Content -->
  <div style="margin-top: 20px;" class="card">
  <h2>Sales Overview</h2>
  <p>Monthly performance (last 6 months)</p>

  <div class="graph">
    <!-- Line chart overlay -->
    <div class="graph-line">
      <svg viewBox="0 0 600 240" preserveAspectRatio="none">
        <path d="M0,150 L100,100 L200,180 L300,80 L400,120 L500,60 L600,90" />
      </svg>
    </div>

    <!-- Bars (set --value for each month, 0–100) -->
    <div class="bar" style="--value:60"><div></div><span>Jan</span></div>
    <div class="bar" style="--value:80"><div></div><span>Feb</span></div>
    <div class="bar" style="--value:45"><div></div><span>Mar</span></div>
    <div class="bar" style="--value:90"><div></div><span>Apr</span></div>
    <div class="bar" style="--value:70"><div></div><span>May</span></div>
    <div class="bar" style="--value:50"><div></div><span>Jun</span></div>
  </div>
</div>
