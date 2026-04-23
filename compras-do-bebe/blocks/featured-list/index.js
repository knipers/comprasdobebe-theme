(function(wp){
  if(!wp || !wp.blocks) return;
  var el = wp.element.createElement;
  var registerBlockType = wp.blocks.registerBlockType;
  var InspectorControls = wp.blockEditor && wp.blockEditor.InspectorControls ? wp.blockEditor.InspectorControls : (wp.editor ? wp.editor.InspectorControls : null);
  var PanelBody = wp.components.PanelBody;
  var TextControl = wp.components.TextControl;
  var RangeControl = wp.components.RangeControl;
  var TextareaControl = wp.components.TextareaControl;
  var ServerSideRender = wp.serverSideRender;

  registerBlockType('cdb/featured-list', {
    edit: function(props){
      var at = props.attributes || {};
      var set = props.setAttributes;

      var controls = InspectorControls ? el(InspectorControls, {},
        el(PanelBody, {title: 'Configurações', initialOpen: true},
          el(TextControl, {
            label: 'Slug da categoria',
            value: at.categorySlug || '',
            onChange: function(v){ set({categorySlug: v}); },
            help: 'Ex: home-sono, home-alimentacao, home-higiene-organizacao, guias-de-compra'
          }),
          el(RangeControl, {
            label: 'Quantidade',
            value: at.count || 3,
            min: 1,
            max: 12,
            onChange: function(v){ set({count: v}); }
          }),
          el(TextareaControl, {
            label: 'Texto quando vazio',
            value: at.emptyText || '',
            onChange: function(v){ set({emptyText: v}); }
          })
        )
      ) : null;

      var preview = ServerSideRender ? el(ServerSideRender, {
        block: 'cdb/featured-list',
        attributes: props.attributes
      }) : el('div', {style:{opacity:.75}}, 'Preview indisponível. Salve e veja no site.');

      return el('div', {}, controls, preview);
    },
    save: function(){ return null; }
  });
})(window.wp);