package com.intranet.infrastructure.web;

import org.springframework.beans.factory.annotation.Value;
import org.springframework.web.bind.annotation.*;
import java.util.HashMap;
import java.util.Map;

@RestController
@RequestMapping("/api/config")
@CrossOrigin(origins = "http://localhost:3000")
public class ConfigController {

    @Value("${features.modulo.financeiro:true}")
    private boolean moduloFinanceiro;

    @Value("${features.modulo.secretaria:true}")
    private boolean moduloSecretaria;

    @Value("${features.modulo.convenios:true}")
    private boolean moduloConvenios;

    @Value("${features.modulo.servicedesk:true}")
    private boolean moduloServiceDesk;

    @Value("${features.modulo.diretoria:true}")
    private boolean moduloDiretoria;

    @Value("${features.modulo.rh:true}")
    private boolean moduloRH;

    @Value("${features.modulo.vendas:true}")
    private boolean moduloVendas;

    @Value("${features.modulo.gamificacao:true}")
    private boolean moduloGamificacao;

    @Value("${features.modulo.estoque:true}")
    private boolean moduloEstoque;

    @GetMapping("/flags")
    public Map<String, Boolean> getFeatureFlags() {
        Map<String, Boolean> flags = new HashMap<>();
        flags.put("financeiro", moduloFinanceiro);
        flags.put("secretaria", moduloSecretaria);
        flags.put("convenios", moduloConvenios);
        flags.put("servicedesk", moduloServiceDesk);
        flags.put("diretoria", moduloDiretoria);
        flags.put("rh", moduloRH);
        flags.put("vendas", moduloVendas);
        flags.put("gamificacao", moduloGamificacao);
        flags.put("estoque", moduloEstoque);
        return flags;
    }
}
