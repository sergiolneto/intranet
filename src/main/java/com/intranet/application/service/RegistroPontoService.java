package com.intranet.application.service;

import com.intranet.domain.model.RegistroPonto;
import com.intranet.infrastructure.repository.RegistroPontoRepository;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;
import java.time.format.DateTimeFormatter;
import java.util.List;
import java.util.UUID;

@Service
public class RegistroPontoService {

    private final RegistroPontoRepository repository;

    public RegistroPontoService(RegistroPontoRepository repository) {
        this.repository = repository;
    }

    public RegistroPonto registrarPonto(String userName, String realName, String tipo) {
        RegistroPonto registro = new RegistroPonto();
        registro.setId(UUID.randomUUID().toString());
        registro.setUserName(userName);
        registro.setRealName(realName);
        registro.setTipo(tipo);
        registro.setDataHora(LocalDateTime.now().format(DateTimeFormatter.ofPattern("dd/MM/yyyy HH:mm:ss")));

        repository.save(registro);
        return registro;
    }

    public List<RegistroPonto> listarMeusRegistros(String userName) {
        return repository.findByUserName(userName);
    }

    public List<RegistroPonto> listarTodos() {
        return repository.findAll();
    }
}
