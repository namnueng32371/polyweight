const SerialPort = require("serialport");
const Readline = require("@serialport/parser-readline");
const express = require("express");
const cors = require("cors");

const app = express();
const port = 3000; // พอร์ตของเซิร์ฟเวอร์
app.use(cors());
app.use(express.json());

let activePort = null;
let parser = null;
let lastWeight = null; // เก็บค่าข้อมูลล่าสุด

// ดึงรายการพอร์ต Serial ที่สามารถใช้ได้
app.get("/get-ports", async (req, res) => {
    try {
        const ports = await SerialPort.list();
        res.json({ ports: ports.map((p) => p.path) });
    } catch (err) {
        res.status(500).json({ error: "ไม่สามารถดึงรายการพอร์ตได้" });
    }
});

// เชื่อมต่อกับพอร์ต Serial ที่เลือก
app.post("/connect-port", (req, res) => {
    const { port } = req.body;
    if (!port) {
        return res.status(400).json({ error: "กรุณาระบุพอร์ต" });
    }

    if (activePort) {
        activePort.close();
        activePort = null;
        parser = null;
    }

    activePort = new SerialPort(port, { baudRate: 9600 });

    activePort.on("open", () => {
        console.log(`เชื่อมต่อกับ ${port} สำเร็จ`);

        parser = activePort.pipe(new Readline({ delimiter: "\r\n" }));

        parser.on("data", (data) => {
            const weightMatch = data.match(/([0-9]+\.[0-9]+)/);
            if (weightMatch) {
                lastWeight = parseFloat(weightMatch[1]);
                console.log("รับข้อมูลน้ำหนัก:", lastWeight);
            }
        });

        res.json({ success: true });
    });

    activePort.on("error", (err) => {
        console.error("เกิดข้อผิดพลาด:", err.message);
        res.status(500).json({ error: "ไม่สามารถเชื่อมต่อกับพอร์ต" });
        activePort = null;
        parser = null;
    });

    activePort.on("close", () => {
        console.log(`ปิดการเชื่อมต่อกับ ${port}`);
        activePort = null;
        parser = null;
    });
});

// ดึงข้อมูลจาก Serial Port
app.get("/serial-data", (req, res) => {
    if (!activePort || !activePort.isOpen) {
        return res
            .status(400)
            .json({ error: "ยังไม่ได้เชื่อมต่อกับพอร์ต หรือพอร์ตถูกปิด" });
    }

    if (lastWeight === null) {
        return res.status(400).json({ error: "ยังไม่มีข้อมูลจากพอร์ต" });
    }

    res.json({ data: lastWeight });
});

// Health Check endpoint
app.get("/is-running", (req, res) => {
    res.json({ status: "running" });
});

// เริ่มต้นเซิร์ฟเวอร์
app.listen(port, () => {
    console.log(`SerialPort API กำลังทำงานที่ http://localhost:${port}`);
});
