local plr = game.Players:CreateLocalPlayer(0)
plr:LoadCharacter()

char = plr.Character
repeat wait() until char and char:FindFirstChild("Torso")

char.Torso.BrickColor = BrickColor.new("Black")
char["Left Arm"].BrickColor = BrickColor.new("White")
char["Right Arm"].BrickColor = BrickColor.new("White")
char["Left Leg"].BrickColor = BrickColor.new("Black")
char["Right Leg"].BrickColor = BrickColor.new("Black")
char.Head.BrickColor = BrickColor.new("White")

local Face = char.Head:FindFirstChild("face")
Face.Texture = "http://bloxrl.lol/images/items/faces/face_1409.png"

            local Hat1 = game:GetObjects("http://bloxrl.lol/assets/catalog/hats/hat_2404.rbxm")[1]
            if Hat1 then
                Hat1.Parent = char
            end
