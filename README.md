# ModuledPage
Plugin with page elements. 

`base3.json` identifies this reusable page-module implementation in the BASE3
module registry. The BASE3 5 version reuses the established CoreFoundation page-module
contracts. `IMvcView` is now registered as a generic default by Core,
not by this module, so `ModuledPage` works alongside `ContentManagement`
without duplicating that shared binding. See [PRIVACY.md](PRIVACY.md) for processing
and deployment boundaries.
