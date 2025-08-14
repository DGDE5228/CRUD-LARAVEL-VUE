<template>
  <div>
    <h1>CRUD Boletos y Códigos</h1>

    <section>
      <h2>Agregar Boleto</h2>
      <input v-model="boleto.nombre" placeholder="Nombre">
      <input v-model.number="boleto.precio" placeholder="Precio" type="number">
      <button @click="crearBoleto">Guardar</button>
      <ul>
        <li v-for="b in boletos" :key="b.id">{{ b.nombre }} - ${{ b.precio }}</li>
      </ul>
    </section>

    <section>
      <h2>Agregar Código de Descuento</h2>
      <input v-model="codigo.codigo" placeholder="Código">
      <input v-model.number="codigo.cantidad_descuento" placeholder="Descuento" type="number">
      <button @click="crearCodigo">Guardar</button>
      <ul>
        <li v-for="c in codigos" :key="c.id">{{ c.codigo }} - ${{ c.cantidad_descuento }}</li>
      </ul>
    </section>

    <section>
      <h2>Probar Código</h2>
      <select v-model="prueba.boleto_id">
        <option v-for="b in boletos" :value="b.id">{{ b.nombre }}</option>
      </select>
      <input v-model="prueba.codigo" placeholder="Código">
      <button @click="probarCodigo">Probar</button>
      <div v-if="resultado">
        <p>Boleto: {{ resultado.boleto }}</p>
        <p>Precio original: {{ resultado.precio_original }}</p>
        <p>Precio con descuento: {{ resultado.precio_con_descuento }}</p>
      </div>
    </section>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      boletos: [],
      boleto: { nombre: '', precio: '' },
      codigos: [],
      codigo: { codigo: '', cantidad_descuento: '' },
      prueba: { boleto_id: '', codigo: '' },
      resultado: null
    }
  },
  mounted() {
    this.getBoletos();
    this.getCodigos();
  },
  methods: {
    async getBoletos() {
      const res = await axios.get('/api/boletos');
      this.boletos = res.data;
    },
    async getCodigos() {
      const res = await axios.get('/api/codigos');
      this.codigos = res.data;
    },
    async crearBoleto() {
      await axios.post('/api/boletos', this.boleto);
      this.boleto = { nombre: '', precio: '' };
      this.getBoletos();
    },
    async crearCodigo() {
      await axios.post('/api/codigos', this.codigo);
      this.codigo = { codigo: '', cantidad_descuento: '' };
      this.getCodigos();
    },
    async probarCodigo() {
      const res = await axios.post('/api/probar-codigo', this.prueba);
      this.resultado = res.data;
    }
  }
}
</script>
