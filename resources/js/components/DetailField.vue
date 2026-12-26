<template>
  <PanelItem :index="index" :field="field">
    <template #value>
      <iframe
        v-if="src"
        class="soundcloud-player"
        :src="src"
        :title="field.name"
        scrolling="no"
      ></iframe>
      <span v-else>&mdash;</span>
    </template>
  </PanelItem>
</template>

<script>
import playerUrl from '../playerUrl'

export default {
  props: ['index', 'resource', 'resourceName', 'resourceId', 'field'],

  computed: {
    src() {
      return playerUrl(this.field.value, false)
    },
  },
}
</script>
