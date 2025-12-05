const express = require('express');
const mysql = require('mysql2');
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'reunion',
});

app.post('/login', (req, res) => {
    const { email, password } = req.body;
    db.query('SELECT * FROM users WHERE email = ?', [email], (err, results) => {
        if (err) return res.status(500).json({ message: 'Database error' });

        if (results.length === 0) {
            return res.status(401).json({ message: 'Invalid email or password' });
        }

        const user = results[0];
        bcrypt.compare(password, user.password_hash, (err, isMatch) => {
            if (err) return res.status(500).json({ message: 'Error verifying password' });

            if (isMatch) {
                const token = jwt.sign({ id: user.user_id, name: user.full_name }, 'secretkey');
                return res.status(200).json({ token, fullName: user.full_name });
            } else {
                return res.status(401).json({ message: 'Invalid email or password' });
            }
        });
    });
});

app.listen(5000, () => console.log('Backend running on http://localhost:5000'));
