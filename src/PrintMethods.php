<?php

namespace PrintMethods;

class PrintMethods
{

    /**
     * Show a print response for the webhook received
     * 
     * @param string $method Methods available in api https://core.telegram.org/bots/api#available-methods
     * @param array $data
     * 
     * @return void
     */
    public static function call(string $method, array $data) : void
    {

        echo json_encode([
            'method' => $method,
            ...$data
        ], JSON_PRETTY_PRINT);

    }

    /**
     * Use this method to send text messages.
     * 
     * @see https://core.telegram.org/bots/api#sendmessage
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendMessage(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to forward messages of any kind.
     * 
     * @see https://core.telegram.org/bots/api#forwardmessage
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function forwardMessage(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to forward messages of any kind.
     * 
     * @see https://core.telegram.org/bots/api#forwardmessages
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function forwardMessages(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to copy messages of any kind.
     * 
     * @see https://core.telegram.org/bots/api#copymessage
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function copyMessage(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to copy messages of any kind.
     * 
     * @see https://core.telegram.org/bots/api#copymessages
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function copyMessages(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send photos.
     * 
     * @see https://core.telegram.org/bots/api#sendphoto
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendPhoto(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send audio files, if you want Telegram clients to display them in the music player.
     * 
     * @see https://core.telegram.org/bots/api#sendaudio
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendAudio(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send general files.
     * 
     * @see https://core.telegram.org/bots/api#senddocument
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendDocument(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send video files, Telegram clients support MPEG4 videos (other formats may be sent as Document).
     * 
     * @see https://core.telegram.org/bots/api#sendvideo
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendVideo(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send animation files (GIF or H.264/MPEG-4 AVC video without sound).
     * 
     * @see https://core.telegram.org/bots/api#sendanimation
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendAnimation(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send audio files, if you want Telegram clients to display the file as a playable voice message.
     * 
     * @see https://core.telegram.org/bots/api#sendvoice
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendVoice(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * As of v.4.0, Telegram clients support rounded square MPEG4 videos of up to 1 minute long.
     * 
     * @see https://core.telegram.org/bots/api#sendvideonote
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendVideoNote(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send paid media to channel chats.
     * 
     * @see https://core.telegram.org/bots/api#sendpaidmedia
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendPaidMedia(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send a group of photos, videos, documents or audios as an album.
     * 
     * @see https://core.telegram.org/bots/api#sendmediagroup
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendMediaGroup(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send point on the map.
     * 
     * @see https://core.telegram.org/bots/api#sendlocation
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendLocation(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit live location messages.
     * 
     * @see https://core.telegram.org/bots/api#editmessagelivelocation
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editMessageLiveLocation(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to stop updating a live location message before live_period expires.
     * 
     * @see https://core.telegram.org/bots/api#stopmessagelivelocation
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function stopMessageLiveLocation(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit a checklist on behalf of a connected business account.
     * 
     * @see https://core.telegram.org/bots/api#editmessagechecklist
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editMessageChecklist(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send information about a venue.
     * 
     * @see https://core.telegram.org/bots/api#sendvenue
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendVenue(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send phone contacts.
     * 
     * @see https://core.telegram.org/bots/api#sendcontact
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendContact(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send a native poll.
     * 
     * @see https://core.telegram.org/bots/api#sendpoll
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendPoll(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send a checklist on behalf of a connected business account.
     * 
     * @see https://core.telegram.org/bots/api#sendchecklist
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendChecklist(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send an animated emoji that will display a random value.
     * 
     * @see https://core.telegram.org/bots/api#senddice
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendDice(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method when you need to tell the user that something is happening on the bot's side.
     * 
     * @see https://core.telegram.org/bots/api#sendchataction
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendChatAction(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the chosen reactions on a message.
     * 
     * @see https://core.telegram.org/bots/api#setmessagereaction
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setMessageReaction(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get a list of profile pictures for a user.
     * 
     * @see https://core.telegram.org/bots/api#getuserprofilephotos
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getUserProfilePhotos(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Changes the emoji status for a given user that previously allowed the bot to manage their emoji status via the Mini App method [requestEmojiStatusAccess](https://core.telegram.org/bots/webapps#initializing-mini-apps).
     * 
     * @see https://core.telegram.org/bots/api#setuseremojistatus
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setUserEmojiStatus(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get basic information about a file and prepare it for downloading.
     * 
     * @see https://core.telegram.org/bots/api#getfile
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getFile(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to ban a user in a group, a supergroup or a channel.
     * 
     * @see https://core.telegram.org/bots/api#banchatmember
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function banChatMember(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to unban a previously banned user in a supergroup or channel.
     * 
     * @see https://core.telegram.org/bots/api#unbanchatmember
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function unbanChatMember(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to restrict a user in a supergroup.
     * 
     * @see https://core.telegram.org/bots/api#restrictchatmember
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function restrictChatMember(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to promote or demote a user in a supergroup or a channel.
     * 
     * @see https://core.telegram.org/bots/api#promotechatmember
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function promoteChatMember(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set a custom title for an administrator in a supergroup promoted by the bot.
     * 
     * @see https://core.telegram.org/bots/api#setchatadministratorcustomtitle
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setChatAdministratorCustomTitle(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to ban a channel chat in a supergroup or a channel.
     * 
     * @see https://core.telegram.org/bots/api#banchatsenderchat
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function banChatSenderChat(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to unban a previously banned channel chat in a supergroup or channel.
     * 
     * @see https://core.telegram.org/bots/api#unbanchatsenderchat
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function unbanChatSenderChat(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set default chat permissions for all members.
     * 
     * @see https://core.telegram.org/bots/api#setchatpermissions
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setChatPermissions(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to generate a new primary invite link for a chat; any previously generated primary link is revoked.
     * 
     * @see https://core.telegram.org/bots/api#exportchatinvitelink
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function exportChatInviteLink(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to create an additional invite link for a chat.
     * 
     * @see https://core.telegram.org/bots/api#createchatinvitelink
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function createChatInviteLink(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit a non-primary invite link created by the bot.
     * 
     * @see https://core.telegram.org/bots/api#editchatinvitelink
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editChatInviteLink(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to revoke an invite link created by the bot.
     * 
     * @see https://core.telegram.org/bots/api#revokechatinvitelink
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function revokeChatInviteLink(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to approve a chat join request.
     * 
     * @see https://core.telegram.org/bots/api#approvechatjoinrequest
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function approveChatJoinRequest(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to decline a chat join request.
     * 
     * @see https://core.telegram.org/bots/api#declinechatjoinrequest
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function declineChatJoinRequest(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set a new profile photo for the chat.
     * 
     * @see https://core.telegram.org/bots/api#setchatphoto
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setChatPhoto(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete a chat photo.
     * 
     * @see https://core.telegram.org/bots/api#deletechatphoto
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteChatPhoto(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the title of a chat.
     * 
     * @see https://core.telegram.org/bots/api#setchattitle
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setChatTitle(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the description of a group, a supergroup or a channel.
     * 
     * @see https://core.telegram.org/bots/api#setchatdescription
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setChatDescription(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to add a message to the list of pinned messages in a chat.
     * 
     * @see https://core.telegram.org/bots/api#pinchatmessage
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function pinChatMessage(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to remove a message from the list of pinned messages in a chat.
     * 
     * @see https://core.telegram.org/bots/api#unpinchatmessage
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function unpinChatMessage(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to clear the list of pinned messages in a chat.
     * 
     * @see https://core.telegram.org/bots/api#unpinallchatmessages
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function unpinAllChatMessages(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method for your bot to leave a group, supergroup or channel.
     * 
     * @see https://core.telegram.org/bots/api#leavechat
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function leaveChat(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get up to date information about the chat (current name of the user for one-on-one conversations, current username of a user, group or channel, etc.).
     * 
     * @see https://core.telegram.org/bots/api#getchat
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getChat(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get a list of administrators in a chat, which aren't bots.
     * 
     * @see https://core.telegram.org/bots/api#getchatadministrators
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getChatAdministrators(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the number of members in a chat.
     * 
     * @see https://core.telegram.org/bots/api#getchatmembercount
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getChatMemberCount(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get information about a member of a chat.
     * 
     * @see https://core.telegram.org/bots/api#getchatmember
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getChatMember(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set a new group sticker set for a supergroup.
     * 
     * @see https://core.telegram.org/bots/api#setchatstickerset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setChatStickerSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete a group sticker set from a supergroup.
     * 
     * @see https://core.telegram.org/bots/api#deletechatstickerset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteChatStickerSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get custom emoji stickers, which can be used as a forum topic icon by any user.
     * 
     * @see https://core.telegram.org/bots/api#getforumtopiciconstickers
     * 
     * @return void
     */
    public static function getForumTopicIconStickers() : void
    {
        self::call(__FUNCTION__, []);
    }

    /**
     * Use this method to create a topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#createforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function createForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit name and icon of a topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#editforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to close an open topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#closeforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function closeForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to reopen a closed topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#reopenforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function reopenForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete a forum topic along with all its messages in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#deleteforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to clear the list of pinned messages in a forum topic.
     * 
     * @see https://core.telegram.org/bots/api#unpinallforumtopicmessages
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function unpinAllForumTopicMessages(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit the name of the 'General' topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#editgeneralforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editGeneralForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to close an open 'General' topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#closegeneralforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function closeGeneralForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to reopen a closed 'General' topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#reopengeneralforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function reopenGeneralForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to hide the 'General' topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#hidegeneralforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function hideGeneralForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to unhide the 'General' topic in a forum supergroup chat.
     * 
     * @see https://core.telegram.org/bots/api#unhidegeneralforumtopic
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function unhideGeneralForumTopic(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to clear the list of pinned messages in a General forum topic.
     * The bot must be an administrator in the chat for this to work and must have the can_pin_messages administrator right in the supergroup.
     * 
     * @see https://core.telegram.org/bots/api#unpinallgeneralforumtopicmessages
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function unpinAllGeneralForumTopicMessages(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send answers to callback queries sent from inline keyboards.
     * 
     * @see https://core.telegram.org/bots/api#answercallbackquery
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function answerCallbackQuery(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the list of boosts added to a chat by a user.
     * 
     * @see https://core.telegram.org/bots/api#getuserchatboosts
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getUserChatBoosts(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get information about the connection of the bot with a business account.
     * 
     * @see https://core.telegram.org/bots/api#getbusinessconnection
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getBusinessConnection(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the list of the bot's commands.
     * See https://core.telegram.org/bots#commands for more details about bot commands.
     * 
     * @see https://core.telegram.org/bots/api#setmycommands
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setMyCommands(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete the list of the bot's commands for the given scope and user language.
     * 
     * @see https://core.telegram.org/bots/api#deletemycommands
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteMyCommands(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the current list of the bot's commands for the given scope and user language.
     * 
     * @see https://core.telegram.org/bots/api#getmycommands
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getMyCommands(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the bot's name.
     * 
     * @see https://core.telegram.org/bots/api#setmyname
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setMyName(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the current bot name for the given user language.
     * 
     * @see https://core.telegram.org/bots/api#getmyname
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getMyName(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the bot's description, which is shown in the chat with the bot if the chat is empty.
     * 
     * @see https://core.telegram.org/bots/api#setmydescription
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setMyDescription(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the current bot description for the given user language.
     * 
     * @see https://core.telegram.org/bots/api#getmydescription
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getMyDescription(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the bot's short description, which is shown on the bot's profile page and is sent together with the link when users share the bot.
     * 
     * @see https://core.telegram.org/bots/api#setmyshortdescription
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setMyShortDescription(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the current bot short description for the given user language.
     * 
     * @see https://core.telegram.org/bots/api#getmyshortdescription
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getMyShortDescription(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the bot's menu button in a private chat, or the default menu button.
     * 
     * @see https://core.telegram.org/bots/api#setchatmenubutton
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setChatMenuButton(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the current value of the bot's menu button in a private chat, or the default menu button.
     * 
     * @see https://core.telegram.org/bots/api#getchatmenubutton
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getChatMenuButton(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the default administrator rights requested by the bot when it's added as an administrator to groups or channels.
     * 
     * @see https://core.telegram.org/bots/api#setmydefaultadministratorrights
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setMyDefaultAdministratorRights(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get the current default administrator rights of the bot.
     * 
     * @see https://core.telegram.org/bots/api#getmydefaultadministratorrights
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getMyDefaultAdministratorRights(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit text and game messages.
     * 
     * @see https://core.telegram.org/bots/api#editmessagetext
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editMessageText(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit captions of messages.
     * 
     * @see https://core.telegram.org/bots/api#editmessagecaption
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editMessageCaption(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit animation, audio, document, photo, or video messages.
     * 
     * @see https://core.telegram.org/bots/api#editmessagemedia
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editMessageMedia(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to edit only the reply markup of messages.
     * 
     * @see https://core.telegram.org/bots/api#editmessagereplymarkup
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editMessageReplyMarkup(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to stop a poll which was sent by the bot.
     * 
     * @see https://core.telegram.org/bots/api#stoppoll
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function stopPoll(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete a message, including service messages, with the following limitations:
     * - A message can only be deleted if it was sent less than 48 hours ago.
     * - A dice message in a private chat can only be deleted if it was sent more than 24 hours ago.
     * - Bots can delete outgoing messages in private chats, groups, and supergroups.
     * - Bots can delete incoming messages in private chats.
     * - Bots granted can_post_messages permissions can delete outgoing messages in channels.
     * - If the bot is an administrator of a group, it can delete any message there.
     * - If the bot has can_delete_messages permission in a supergroup or a channel, it can delete any message there.
     * 
     * @see https://core.telegram.org/bots/api#deletemessage
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteMessage(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete multiple messages simultaneously.
     * 
     * @see https://core.telegram.org/bots/api#deleteMessages
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteMessages(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Returns the list of gifts that can be sent by the bot to users and channel chats.
     * 
     * @see https://core.telegram.org/bots/api#getavailablegifts
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getAvailableGifts(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Sends a gift to the given user or channel chat.
     * 
     * @see https://core.telegram.org/bots/api#sendgift
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendGift(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Gifts a Telegram Premium subscription to the given user.
     * 
     * @see https://core.telegram.org/bots/api#giftpremiumsubscription
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function giftPremiumSubscription(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Verifies a user [on behalf of the organization](https://telegram.org/verify#third-party-verification) which is represented by the bot.
     * 
     * @see https://core.telegram.org/bots/api#verifyuser
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function verifyUser(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Verifies a chat [on behalf of the organization](https://telegram.org/verify#third-party-verification) which is represented by the bot.
     * 
     * @see https://core.telegram.org/bots/api#verifychat
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function verifyChat(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Removes verification from a user who is currently verified [on behalf of the organization](https://telegram.org/verify#third-party-verification) represented by the bot.
     * 
     * @see https://core.telegram.org/bots/api#removeuserverification
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function removeUserVerification(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Removes verification from a chat that is currently verified [on behalf of the organization](https://telegram.org/verify#third-party-verification) represented by the bot.
     * 
     * @see https://core.telegram.org/bots/api#removechatverification
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function removeChatVerification(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Marks incoming message as read on behalf of a business account.
     * 
     * @see https://core.telegram.org/bots/api#readbusinessmessage
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function readBusinessMessage(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Delete messages on behalf of a business account.
     * 
     * @see https://core.telegram.org/bots/api#deletebusinessmessages
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteBusinessMessages(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Changes the first and last name of a managed business account.
     * 
     * @see https://core.telegram.org/bots/api#setbusinessaccountname
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setBusinessAccountName(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Changes the username of a managed business account.
     * 
     * @see https://core.telegram.org/bots/api#setbusinessaccountusername
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setBusinessAccountUsername(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Changes the bio of a managed business account. Requires the can_change_bio business bot right.
     * 
     * @see https://core.telegram.org/bots/api#setbusinessaccountbio
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setBusinessAccountBio(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Changes the profile photo of a managed business account. Requires the can_edit_profile_photo business bot right.
     * 
     * @see https://core.telegram.org/bots/api#setbusinessaccountprofilephoto
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setBusinessAccountProfilePhoto(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Removes the current profile photo of a managed business account. Requires the can_edit_profile_photo business bot right.
     * 
     * @see https://core.telegram.org/bots/api#removebusinessaccountprofilephoto
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function removeBusinessAccountProfilePhoto(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Changes the privacy settings pertaining to incoming gifts in a managed business account. Requires the can_change_gift_settings business bot right.
     * 
     * @see https://core.telegram.org/bots/api#setbusinessaccountgiftsettings
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setBusinessAccountGiftSettings(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Returns the amount of Telegram Stars owned by a managed business account. Requires the can_view_gifts_and_stars business bot right.
     * 
     * @see https://core.telegram.org/bots/api#getbusinessaccountstarbalance
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getBusinessAccountStarBalance(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Transfers Telegram Stars from the business account balance to the bot's balance. Requires the can_transfer_stars business bot right.
     * 
     * @see https://core.telegram.org/bots/api#transferbusinessaccountstars
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function transferBusinessAccountStars(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Returns the gifts received and owned by a managed business account. Requires the can_view_gifts_and_stars business bot right.
     * 
     * @see https://core.telegram.org/bots/api#getbusinessaccountgifts
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getBusinessAccountGifts(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Converts a given regular gift to Telegram Stars. Requires the can_convert_gifts_to_stars business bot right.
     * 
     * @see https://core.telegram.org/bots/api#convertgifttostars
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function convertGiftToStars(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Upgrades a given regular gift to a unique gift.
     * 
     * @see https://core.telegram.org/bots/api#upgradegift
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function upgradeGift(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Transfers an owned unique gift to another user.
     * 
     * @see https://core.telegram.org/bots/api#transfergift
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function transferGift(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Posts a story on behalf of a managed business account.
     * 
     * @see https://core.telegram.org/bots/api#poststory
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function postStory(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Edits a story previously posted by the bot on behalf of a managed business account.
     * 
     * @see https://core.telegram.org/bots/api#editstory
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editStory(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Deletes a story previously posted by the bot on behalf of a managed business account.
     * 
     * @see https://core.telegram.org/bots/api#deletestory
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteStory(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send static .WEBP, animated .TGS, or video .WEBM stickers.
     * 
     * @see https://core.telegram.org/bots/api#sendsticker
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendSticker(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get a sticker set.
     * 
     * @see https://core.telegram.org/bots/api#getstickerset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getStickerSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get information about custom emoji stickers by their identifiers.
     * 
     * @see https://core.telegram.org/bots/api#getcustomemojistickers
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getCustomEmojiStickers(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to upload a .PNG file with a sticker for later use in createNewStickerSet and addStickerToSet methods (can be used multiple times).
     * 
     * @see https://core.telegram.org/bots/api#uploadstickerfile
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function uploadStickerFile(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to create a new sticker set owned by a user.
     * 
     * @see https://core.telegram.org/bots/api#createnewstickerset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function createNewStickerSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to add a new sticker to a set created by the bot.
     * 
     * @see https://core.telegram.org/bots/api#addstickertoset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function addStickerToSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to move a sticker in a set created by the bot to a specific position.
     * 
     * @see https://core.telegram.org/bots/api#setstickerpositioninset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setStickerPositionInSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete a sticker from a set created by the bot.
     * 
     * @see https://core.telegram.org/bots/api#deletestickerfromset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteStickerFromSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to replace an existing sticker in a sticker set with a new one.
     * 
     * @see https://core.telegram.org/bots/api#replacestickerinset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function replaceStickerInSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the list of emoji assigned to a regular or custom emoji sticker.
     * 
     * @see https://core.telegram.org/bots/api#setstickeremojilist
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setStickerEmojiList(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change search keywords assigned to a regular or custom emoji sticker.
     * 
     * @see https://core.telegram.org/bots/api#setstickerkeywords
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setStickerKeywords(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to change the mask position of a mask sticker.
     * 
     * @see https://core.telegram.org/bots/api#setstickermaskposition
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setStickerMaskPosition(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set the title of a created sticker set.
     * 
     * @see https://core.telegram.org/bots/api#setstickersettitle
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setStickerSetTitle(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set the thumbnail of a sticker set.
     * 
     * @see https://core.telegram.org/bots/api#setStickerSetThumbnail
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setStickerSetThumbnail(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set the thumbnail of a custom emoji sticker set.
     * 
     * @see https://core.telegram.org/bots/api#setcustomemojistickersetthumbnail
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setCustomEmojiStickerSetThumbnail(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to delete a sticker set that was created by the bot.
     * 
     * @see https://core.telegram.org/bots/api#deletestickerset
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function deleteStickerSet(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send answers to an inline query.
     * 
     * @see https://core.telegram.org/bots/api#answerinlinequery
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function answerInlineQuery(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set the result of an interaction with a Web App and send a corresponding message on behalf of the user to the chat from which the query originated.
     * 
     * @see https://core.telegram.org/bots/api#answerwebappquery
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function answerWebAppQuery(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send invoices.
     * 
     * @see https://core.telegram.org/bots/api#sendinvoice
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendInvoice(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to create a link for an invoice.
     * 
     * @see https://core.telegram.org/bots/api#createinvoicelink
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function createInvoiceLink(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to reply to shipping queries.
     * - If you sent an invoice requesting a shipping address and the parameter is_flexible was specified, the Bot API will send an Update with a shipping_query field to the bot.
     * 
     * @see https://core.telegram.org/bots/api#answershippingquery
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function answerShippingQuery(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to respond to such pre-checkout queries.
     * - Once the user has confirmed their payment and shipping details, the Bot API sends the final confirmation in the form of an Update with the field pre_checkout_query.
     * 
     * @see https://core.telegram.org/bots/api#answerprecheckoutquery
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function answerPreCheckoutQuery(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * A method to get the current Telegram Stars balance of the bot.
     * 
     * @see https://core.telegram.org/bots/api#getmystarbalance
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getMyStarBalance(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Returns the bot's Telegram Star transactions in chronological order.
     * 
     * @see https://core.telegram.org/bots/api#getstartransactions
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getStarTransactions(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to refunds a successful payment in [Telegram Stars](https://t.me/BotNews/90).
     * 
     * @see https://core.telegram.org/bots/api#refundstarpayment
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function refundStarPayment(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Allows the bot to cancel or re-enable extension of a subscription paid in Telegram Stars.
     * 
     * @see https://core.telegram.org/bots/api#edituserstarsubscription
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function editUserStarSubscription(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to send a game.
     * 
     * @see https://core.telegram.org/bots/api#sendgame
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function sendGame(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to set the score of the specified user in a game message.
     * 
     * @see https://core.telegram.org/bots/api#setgamescore
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function setGameScore(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

    /**
     * Use this method to get data for high score tables.
     * 
     * @see https://core.telegram.org/bots/api#getgamehighscores
     * 
     * @param array $data
     * 
     * @return void
     */
    public static function getGameHighScores(array $data) : void
    {
        self::call(__FUNCTION__, $data);
    }

}