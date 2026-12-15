@extends('layout.app')

@section('title', 'การ์ดถึง' . $to)

@section('content')
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Charm:wght@700&family=Prompt:wght@400;500;600;700&display=swap');

    body {
      position: relative;
      min-height: 100vh;
      margin: 0;
      padding: 40px 16px;
      font-family: 'Prompt', sans-serif;
      background: radial-gradient(circle at center, #141926 0%, #090b10 100%);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
    }

    #fireworks-canvas {
      position: fixed;
      inset: 0;
      width: 100vw;
      height: 100vh;
      pointer-events: none;
      z-index: 0;
    }

    /* กล่องการ์ดสีขาวนวลขอบทอง ตามแบบในรูป */
    .card {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 480px;
      padding: 42px 36px;
      border-radius: 26px;
      text-align: center;
      background: #f5f5f7;
      border: 2.5px solid #d4af37;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7), 0 0 25px rgba(212, 175, 55, 0.25);
    }

    /* ป้ายแคปซูล Happy New Year ด้านบน */
    .card::before {
      content: "✨ Happy New Year ✨";
      display: inline-block;
      padding: 6px 22px;
      border-radius: 999px;
      font-size: 0.85rem;
      font-weight: 600;
      color: #ffffff;
      background: linear-gradient(90deg, #ff3b6b 0%, #ff7b54 50%, #ffb26b 100%);
      box-shadow: 0 4px 12px rgba(255, 59, 107, 0.35);
      margin-bottom: 18px;
    }

    /* หัวข้อหลักฟอนต์ตัวเขียนสีทอง */
    .card h1 {
      font-family: 'Charm', 'Prompt', cursive;
      font-size: clamp(2.3rem, 5vw, 2.9rem);
      font-weight: 700;
      margin: 0 0 18px 0;
      background: linear-gradient(180deg, #d4a017 0%, #b8860b 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      filter: drop-shadow(0 2px 3px rgba(184, 134, 11, 0.2));
    }

    .card h1::before,
    .card h1::after {
      content: " 🎆 ";
      -webkit-text-fill-color: initial;
      font-size: 1.8rem;
      vertical-align: middle;
    }

    /* ชื่อผู้รับ */
    .card h2 {
      font-size: 1.15rem;
      font-weight: 700;
      color: #2d3748;
      margin: 0 0 16px 0;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    .card h2::before {
      content: "🎁";
      font-size: 1.15rem;
    }

    /* กล่องข้อความคำอวยพรสีขาวด้านใน */
    .card p:first-of-type {
      font-size: 1.08rem;
      line-height: 1.85;
      color: #334155;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 22px 20px;
      margin: 0 0 20px 0;
      word-break: break-word;
      box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    /* ชื่อผู้ส่ง */
    .card p:last-of-type {
      font-size: 1.05rem;
      font-weight: 700;
      color: #2d3748;
      margin: 0 0 28px 0;
    }

    .card p:last-of-type::before {
      content: "✍️ ";
    }

    /* ปุ่มสร้างการ์ดใหม่ */
    .card a {
      display: inline-block;
      width: 85%;
      padding: 14px 24px;
      border-radius: 14px;
      text-decoration: none;
      font-size: 1rem;
      font-weight: 700;
      color: #ffffff;
      background: linear-gradient(90deg, #ff3b6b 0%, #ff8c42 100%);
      box-shadow: 0 8px 20px rgba(255, 59, 107, 0.35);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card a:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(255, 59, 107, 0.5);
    }
  </style>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (document.getElementById('fireworks-canvas')) return;

      const canvas = document.createElement('canvas');
      canvas.id = 'fireworks-canvas';
      document.body.prepend(canvas);

      const ctx = canvas.getContext('2d');
      let width = canvas.width = window.innerWidth;
      let height = canvas.height = window.innerHeight;

      window.addEventListener('resize', () => {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
      });

      const fireworks = [];
      const particles = [];
      // สีพลุสดใสสไตล์ในรูป (เหลืองทอง ชมพูบานเย็น เขียวมิ้นท์ ส้ม ฟ้า)
      const colors = ['#FFD700', '#FF1493', '#00FF7F', '#FF8C00', '#00BFFF', '#FF4500', '#E040FB'];

      class Firework {
        constructor() {
          this.x = Math.random() * width;
          this.y = height;
          this.targetX = Math.random() * width;
          this.targetY = Math.random() * (height * 0.65);
          this.speed = 4 + Math.random() * 3;
          this.angle = Math.atan2(this.targetY - this.y, this.targetX - this.x);
          this.vx = Math.cos(this.angle) * this.speed;
          this.vy = Math.sin(this.angle) * this.speed;
          this.color = colors[Math.floor(Math.random() * colors.length)];
        }
        update(index) {
          this.x += this.vx;
          this.y += this.vy;
          if (this.y <= this.targetY) {
            this.explode();
            fireworks.splice(index, 1);
          }
        }
        draw() {
          ctx.beginPath();
          ctx.arc(this.x, this.y, 2, 0, Math.PI * 2);
          ctx.fillStyle = this.color;
          ctx.fill();
        }
        explode() {
          const count = 90 + Math.floor(Math.random() * 40);
          for (let i = 0; i < count; i++) {
            particles.push(new Particle(this.x, this.y, this.color));
          }
        }
      }

      // วาดพลุแบบเส้นแฉกพุ่งกระจายเหมือนในรูป
      class Particle {
        constructor(x, y, color) {
          this.x = x;
          this.y = y;
          this.prevX = x;
          this.prevY = y;
          this.color = Math.random() > 0.25 ? color : colors[Math.floor(Math.random() * colors.length)];
          const angle = Math.random() * Math.PI * 2;
          const speed = Math.random() * 8 + 2;
          this.vx = Math.cos(angle) * speed;
          this.vy = Math.sin(angle) * speed;
          this.gravity = 0.04;
          this.friction = 0.95;
          this.alpha = 1;
          this.decay = Math.random() * 0.015 + 0.012;
        }
        update(index) {
          this.prevX = this.x;
          this.prevY = this.y;
          this.vx *= this.friction;
          this.vy *= this.friction;
          this.vy += this.gravity;
          this.x += this.vx;
          this.y += this.vy;
          this.alpha -= this.decay;
          if (this.alpha <= 0) particles.splice(index, 1);
        }
        draw() {
          ctx.save();
          ctx.globalAlpha = this.alpha;
          ctx.beginPath();
          ctx.moveTo(this.prevX, this.prevY);
          ctx.lineTo(this.x, this.y);
          ctx.strokeStyle = this.color;
          ctx.lineWidth = 2.2;
          ctx.shadowBlur = 6;
          ctx.shadowColor = this.color;
          ctx.stroke();
          ctx.restore();
        }
      }

      // ยิงพลุเปิดฉากทันทีหลายลูก
      for (let i = 0; i < 8; i++) {
        setTimeout(() => fireworks.push(new Firework()), i * 200);
      }

      function animate() {
        requestAnimationFrame(animate);
        ctx.fillStyle = 'rgba(12, 15, 24, 0.22)';
        ctx.fillRect(0, 0, width, height);

        if (Math.random() < 0.16) {
          fireworks.push(new Firework());
        }

        for (let i = fireworks.length - 1; i >= 0; i--) {
          fireworks[i].update(i);
          if (fireworks[i]) fireworks[i].draw();
        }
        for (let i = particles.length - 1; i >= 0; i--) {
          particles[i].update(i);
          if (particles[i]) particles[i].draw();
        }
      }
      animate();
    });
  </script>

  <div class="card">
    <h1>การ์ดอวยพร</h1>

    <h2>ถึง {{ $to }}</h2>

    <p>{{ $wish }}</p>

    <p>จาก {{ $to }}</p>

    <a href="{{ route('card.index') }}">สร้างการ์ดใหม่</a>
  </div>
@endsection
