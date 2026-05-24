package com.intranet.application.service;

import com.intranet.domain.model.User;
import com.intranet.infrastructure.repository.UserRepository;
import org.springframework.stereotype.Service;

@Service
public class AuthenticationService {

    private final UserRepository userRepository;

    public AuthenticationService(UserRepository userRepository) {
        this.userRepository = userRepository;
    }

    public User authenticate(String username, String password) {
        User user = userRepository.findByUserName(username);
        if (user != null && user.getPassword().equals(password) && Boolean.TRUE.equals(user.getAtivo())) {
            return user;
        }
        return null;
    }
}
