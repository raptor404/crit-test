<template>
    <div class="main">
        <SlotSection></SlotSection>
        <Runnaway/>
    </div>
</template>

<script>
   import SlotSection from './slot-section';
   import Runnaway from './runnaway';
    export default {
        name: "base.vue",
        components: {SlotSection, Runnaway},
    }
</script>

<style scoped>
  .main {
      width:225px;
      height: 100px;
      margin: auto;
  }
</style>
