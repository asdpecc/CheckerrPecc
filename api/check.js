module.exports = (req, res) => {
  const lista = (req.query.lista || '').toString().trim();
  res.setHeader('Content-Type', 'text/html; charset=UTF-8');
  if (!lista) {
    res.status(200).send('❌ REPROVADO | ERRO | Entrada vazia');
    return;
  }
  const parts = lista.split('|').map(s => s.trim());
  const num = parts[0] || '';
  const luhn = s => {
    let sum = 0;
    let dbl = false;
    for (let i = s.length - 1; i >= 0; i--) {
      let d = s.charCodeAt(i) - 48;
      if (d < 0 || d > 9) return false;
      if (dbl) {
        d *= 2;
        if (d > 9) d -= 9;
      }
      sum += d;
      dbl = !dbl;
    }
    return sum % 10 === 0;
  };
  const ok = luhn(num);
  if (ok) {
    res.status(200).send('✅ APROVADO | Luhn válido | Simulação');
  } else {
    res.status(200).send('❌ REPROVADO | Luhn inválido | Simulação');
  }
};
