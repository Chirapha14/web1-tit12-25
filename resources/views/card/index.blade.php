@extends('layout.app')

@section('title', 'สร้างการ์ดอวยพรปีใหม่')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&family=Sriracha&display=swap" rel="stylesheet">

<style>
    /* พื้นหลังท้องฟ้ายามค่ำคืนสำหรับจุดพลุ */
    .newyear-wrapper {
        font-family: 'Kanit', sans-serif;
        min-height: 85vh;
        background: radial-gradient(ellipse at bottom, #131c2e 0%, #05060a 100%);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 30px 15px;
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        cursor: crosshair; /* เปลี่ยนเมาส์ให้รู้ว่าคลิกจุดพลุเพิ่มได้ */
    }

    /* ผืนผ้าใบสำหรับวาดพลุอยู่ชั้นหลังสุด */
    #fireworksCanvas {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        pointer-events: none;
    }

    /* กล่องฟอร์มดีไซน์การ์ดหรูหรา */
    .card-form-container {
        background: rgba(255, 255, 255, 0.90);
        backdrop-filter: blur(8px);
        max-width: 500px;
        width: 100%;
        padding: 40px 35px;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6), 0 0 35px rgba(255, 215, 0, 0.45);
        border: 3px solid #d4af37;
        position: relative;
        z-index: 2;
        text-align: center;
        cursor: default;
    }

    .badge-ny {
        background: linear-gradient(135deg, #d4145a, #fbb03b);
        color: white;
        padding: 5px 18px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 10px;
        box-shadow: 0 4px 10px rgba(212, 20, 90, 0.3);
    }

    .card-title {
        font-family: 'Sriracha', cursive;
        color: #b8860b;
        font-size: 2.2rem;
        margin-bottom: 5px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .card-subtitle {
        color: #555;
        font-size: 0.95rem;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .form-control-ny {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        font-family: 'Kanit', sans-serif;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
        background-color: #fafafa;
    }

    .form-control-ny:focus {
        outline: none;
        border-color: #d4af37;
        background-color: #fff;
        box-shadow: 0 0 12px rgba(212, 175, 55, 0.3);
    }

    textarea.form-control-ny {
        resize: vertical;
        min-height: 100px;
    }

    .btn-ny-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(45deg, #c0392b, #e74c3c, #d4af37);
        background-size: 200% auto;
        color: white;
        border: none;
        border-radius: 12px;
        font-family: 'Kanit', sans-serif;
        font-size: 1.15rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.4s;
        box-shadow: 0 6px 15px rgba(192, 57, 43, 0.4);
        margin-top: 10px;
    }

    .btn-ny-submit:hover {
        background-position: right center;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 215, 0, 0.6);
    }
</style>

<div class="newyear-wrapper" id="nyWrapper">
    <canvas id="fireworksCanvas"></canvas>

    <div class="card-form-container">
        <span class="badge-ny">✨ Happy New Year ✨</span>
        <h1 class="card-title">🎆 สร้างการ์ดอวยพรปีใหม่ 🎆</h1>
        <p class="card-subtitle">ส่งต่อความสุขและคำอวยพรดีๆ ให้คนพิเศษของคุณ</p>

        <form action="{{ route('card.index') }}" method="get">
            <div class="form-group">
                <label for="to">🎁 ส่งถึง (ชื่อผู้รับ)</label>
                <input type="text" id="to" name="to" class="form-control-ny" placeholder="เช่น คุณสมชาย, เพื่อนรัก..." required>
            </div>

            <div class="form-group">
                <label for="from">✍️ จาก (ชื่อผู้ส่ง)</label>
                <input type="text" id="from" name="from" class="form-control-ny" placeholder="ระบุชื่อของคุณ..." required>
            </div>

            <div class="form-group">
                <label for="wish">🥂 คำอวยพรปีใหม่</label>
                <textarea id="wish" name="wish" class="form-control-ny" placeholder="สวัสดีปีใหม่ ขอให้มีความสุข สุขภาพแข็งแรง ร่ำรวยเงินทอง..." required></textarea>
            </div>

            <button type="submit" class="btn-ny-submit">
                🎉 สร้างการ์ดอวยพรเลย!
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const canvas = document.getElementById('fireworksCanvas');
    const ctx = canvas.getContext('2d');
    const wrapper = document.getElementById('nyWrapper');

    let cw = canvas.width = wrapper.clientWidth;
    let ch = canvas.height = wrapper.clientHeight;

    window.addEventListener('resize', () => {
        cw = canvas.width = wrapper.clientWidth;
        ch = canvas.height = wrapper.clientHeight;
    });

    const fireworks = [];
    const particles = [];
    const colors = [
        '#FFD700', '#FF4500', '#FF1493', '#00FFFF', 
        '#FFA500', '#FFFFFF', '#FF6347', '#ADFF2F', '#FF00FF'
    ];

    function random(min, max) {
        return Math.random() * (max - min) + min;
    }

    class Firework {
        constructor(sx, sy, tx, ty) {
            this.x = sx;
            this.y = sy;
            this.sx = sx;
            this.sy = sy;
            this.tx = tx;
            this.ty = ty;
            this.distanceToTarget = Math.hypot(tx - sx, ty - sy);
            this.distanceTraveled = 0;
            this.coordinates = [];
            this.coordinateCount = 5;
            while (this.coordinateCount--) {
                this.coordinates.push([this.x, this.y]);
            }
            this.angle = Math.atan2(ty - sy, tx - sx);
            this.speed = random(3, 5);
            this.acceleration = 1.045;
            this.color = colors[Math.floor(Math.random() * colors.length)];
        }

        update(index) {
            this.coordinates.pop();
            this.coordinates.unshift([this.x, this.y]);

            this.speed *= this.acceleration;
            const vx = Math.cos(this.angle) * this.speed;
            const vy = Math.sin(this.angle) * this.speed;
            this.distanceTraveled = Math.hypot(this.x + vx - this.sx, this.y + vy - this.sy);

            if (this.distanceTraveled >= this.distanceToTarget) {
                createParticles(this.tx, this.ty, this.color);
                fireworks.splice(index, 1);
            } else {
                this.x += vx;
                this.y += vy;
            }
        }

        draw() {
            ctx.beginPath();
            ctx.moveTo(this.coordinates[this.coordinates.length - 1][0], this.coordinates[this.coordinates.length - 1][1]);
            ctx.lineTo(this.x, this.y);
            ctx.strokeStyle = this.color;
            ctx.lineWidth = 3;
            ctx.stroke();
        }
    }

    class Particle {
        constructor(x, y, color, speedScale = 1) {
            this.x = x;
            this.y = y;
            this.coordinates = [];
            this.coordinateCount = 7;
            while (this.coordinateCount--) {
                this.coordinates.push([this.x, this.y]);
            }
            this.angle = random(0, Math.PI * 2);
            this.speed = random(2, 12) * speedScale; // แตกกระจายวงกว้างขึ้น
            this.friction = 0.94;
            this.gravity = 0.85;
            this.color = color;
            this.alpha = 1;
            this.decay = random(0.012, 0.025); // ค้างบนฟ้านานขึ้น
        }

        update(index) {
            this.coordinates.pop();
            this.coordinates.unshift([this.x, this.y]);
            this.speed *= this.friction;
            this.x += Math.cos(this.angle) * this.speed;
            this.y += Math.sin(this.angle) * this.speed + this.gravity;
            this.alpha -= this.decay;

            if (this.alpha <= this.decay) {
                particles.splice(index, 1);
            }
        }

        draw() {
            ctx.save();
            ctx.globalAlpha = this.alpha;
            ctx.beginPath();
            ctx.moveTo(this.coordinates[this.coordinates.length - 1][0], this.coordinates[this.coordinates.length - 1][1]);
            ctx.lineTo(this.x, this.y);
            ctx.strokeStyle = this.color;
            ctx.lineWidth = 2.2;
            ctx.stroke();
            ctx.restore();
        }
    }

    function createParticles(x, y, color) {
        // เพิ่มจำนวนสะเก็ดพลุเป็น 75 เส้นต่อลูก
        let particleCount = 75;
        while (particleCount--) {
            particles.push(new Particle(x, y, color, 1));
        }

        // สุ่มเกิดพลุวงในอีกสี (Double Burst) 50% ของทั้งหมด
        if (Math.random() > 0.5) {
            const innerColor = colors[Math.floor(Math.random() * colors.length)];
            let innerCount = 35;
            while (innerCount--) {
                particles.push(new Particle(x, y, innerColor, 0.55));
            }
        }
    }

    // ฟังก์ชันยิงพลุชุดใหญ่
    function launchSalvo(count = 2) {
        for (let i = 0; i < count; i++) {
            const startX = random(cw * 0.05, cw * 0.95);
            const targetX = random(cw * 0.05, cw * 0.95);
            const targetY = random(ch * 0.05, ch * 0.55);
            fireworks.push(new Firework(startX, ch, targetX, targetY));
        }
    }

    let timerTick = 0;
    const timerTotal = 12; // ยิงถี่ขึ้นกว่าเดิมมากกว่า 2 เท่า!

    function loop() {
        requestAnimationFrame(loop);

        ctx.globalCompositeOperation = 'destination-out';
        ctx.fillStyle = 'rgba(0, 0, 0, 0.22)';
        ctx.fillRect(0, 0, cw, ch);
        ctx.globalCompositeOperation = 'lighter';

        let i = fireworks.length;
        while (i--) {
            fireworks[i].draw();
            fireworks[i].update(i);
        }

        let j = particles.length;
        while (j--) {
            particles[j].draw();
            particles[j].update(j);
        }

        if (timerTick >= timerTotal) {
            // สุ่มยิงครั้งละ 1 ถึง 3 ลูกพร้อมกัน
            const burstCount = Math.floor(random(1, 4));
            launchSalvo(burstCount);
            timerTick = 0;
        } else {
            timerTick++;
        }
    }

    // คลิกที่พื้นหลังตรงไหน พลุจะพุ่งไปแตกตรงนั้นทันที 3 ลูก!
    wrapper.addEventListener('click', (e) => {
        if (e.target.closest('.card-form-container')) return;
        const rect = wrapper.getBoundingClientRect();
        const clickX = e.clientX - rect.left;
        const clickY = e.clientY - rect.top;
        
        fireworks.push(new Firework(clickX, ch, clickX, clickY));
        fireworks.push(new Firework(clickX - 40, ch, clickX - 60, clickY + 20));
        fireworks.push(new Firework(clickX + 40, ch, clickX + 60, clickY + 20));
    });

    // เปิดฉากยิงชุดใหญ่ 5 ลูกพร้อมกัน!
    launchSalvo(5);
    loop();
});
</script>
@endsection