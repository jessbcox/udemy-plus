import './main.css'

const ogImgBtn = document.querySelector('#og-img-btn')
const ogImgCtr = document.querySelector('#og-img-preview')
const ogImgInput = document.querySelector('#up_og_image')

const mediaFrame = wp.media({
  title: 'Select or Upload Media',
  button: {
    text: 'Use this media'
  },
  multiple: false
})

ogImgBtn.addEventListener('click', event => {
  event.preventDefault()
  mediaFrame.open()
})

mediaFrame.on('select', () => {
  const attachment = mediaFrame.state().get('selection').first().toJSON()

  if (attachment.sizes.openGraph) {
    ogImgCtr.src = attachment.sizes.openGraph.url
    ogImgInput.value = attachment.sizes.openGraph.url
  }
  else {
    alert('The selected image does not have an Open Graph size. Please select a different image.')
    ogImgBtn.click()
  }
})