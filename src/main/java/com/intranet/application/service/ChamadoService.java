package com.intranet.application.service;

import com.intranet.domain.model.Chamado;
import com.intranet.infrastructure.repository.ChamadoRepository;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.UUID;

@Service
public class ChamadoService {

    private final ChamadoRepository repository;

    public ChamadoService(ChamadoRepository repository) {
        this.repository = repository;
    }

    public void abrirChamado(String topico, String assunto, String descricao, String cliente) {
        Chamado chamado = new Chamado();
        chamado.setIdCham(UUID.randomUUID().toString());
        chamado.setTopico(topico);
        chamado.setAssunto(assunto);
        chamado.setDescric(descricao);
        chamado.setCliente(cliente);
        chamado.setDataAbertura(LocalDateTime.now().format(DateTimeFormatter.ofPattern("dd/MM/yyyy HH:mm")));
        chamado.setStatus("Pendente");
        
        repository.save(chamado);
    }
}
