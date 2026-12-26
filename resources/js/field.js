import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-soundcloud', IndexField)
  app.component('detail-soundcloud', DetailField)
  app.component('form-soundcloud', FormField)
})
