<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Live\V20180801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SendAvatarRealtimeText请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，通常是实时会话直播流ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，通常是实时会话直播流ID</p>
 * @method string getText() 获取<p>如果EnableLLm为false，则数字人会口播该文本；如果EnableLLm为true，则数字人会根据文本内容进行回复</p>
 * @method void setText(string $Text) 设置<p>如果EnableLLm为false，则数字人会口播该文本；如果EnableLLm为true，则数字人会根据文本内容进行回复</p>
 * @method string getAudioUrl() 获取<p>语音链接，会直接驱动数字人说话；与Text只用有一个有值，如果二者都有值，AudioUrl优先</p>
 * @method void setAudioUrl(string $AudioUrl) 设置<p>语音链接，会直接驱动数字人说话；与Text只用有一个有值，如果二者都有值，AudioUrl优先</p>
 * @method string getActionText() 获取<p>控制数字人的动作</p>
 * @method void setActionText(string $ActionText) 设置<p>控制数字人的动作</p>
 * @method boolean getInterrupt() 获取<p>是否打断前面的对话</p><p>枚举值：</p><ul><li>ture： 打断</li><li>false： 不打断</li></ul><p>默认值：false</p>
 * @method void setInterrupt(boolean $Interrupt) 设置<p>是否打断前面的对话</p><p>枚举值：</p><ul><li>ture： 打断</li><li>false： 不打断</li></ul><p>默认值：false</p>
 * @method string getVoice() 获取<p>TTS 音色，必须传入 MiniMax 支持的VoiceId</p>
 * @method void setVoice(string $Voice) 设置<p>TTS 音色，必须传入 MiniMax 支持的VoiceId</p>
 * @method string getSpeed() 获取<p>语速</p>
 * @method void setSpeed(string $Speed) 设置<p>语速</p>
 * @method boolean getEnableLLM() 获取<p>是否使用大模型，如果不使用，则数字人会口播该文本；如果使用，则数字人会根据文本内容进行回复</p>
 * @method void setEnableLLM(boolean $EnableLLM) 设置<p>是否使用大模型，如果不使用，则数字人会口播该文本；如果使用，则数字人会根据文本内容进行回复</p>
 */
class SendAvatarRealtimeTextRequest extends AbstractModel
{
    /**
     * @var string <p>通道ID，通常是实时会话直播流ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>如果EnableLLm为false，则数字人会口播该文本；如果EnableLLm为true，则数字人会根据文本内容进行回复</p>
     */
    public $Text;

    /**
     * @var string <p>语音链接，会直接驱动数字人说话；与Text只用有一个有值，如果二者都有值，AudioUrl优先</p>
     */
    public $AudioUrl;

    /**
     * @var string <p>控制数字人的动作</p>
     */
    public $ActionText;

    /**
     * @var boolean <p>是否打断前面的对话</p><p>枚举值：</p><ul><li>ture： 打断</li><li>false： 不打断</li></ul><p>默认值：false</p>
     */
    public $Interrupt;

    /**
     * @var string <p>TTS 音色，必须传入 MiniMax 支持的VoiceId</p>
     */
    public $Voice;

    /**
     * @var string <p>语速</p>
     */
    public $Speed;

    /**
     * @var boolean <p>是否使用大模型，如果不使用，则数字人会口播该文本；如果使用，则数字人会根据文本内容进行回复</p>
     */
    public $EnableLLM;

    /**
     * @param string $ChannelId <p>通道ID，通常是实时会话直播流ID</p>
     * @param string $Text <p>如果EnableLLm为false，则数字人会口播该文本；如果EnableLLm为true，则数字人会根据文本内容进行回复</p>
     * @param string $AudioUrl <p>语音链接，会直接驱动数字人说话；与Text只用有一个有值，如果二者都有值，AudioUrl优先</p>
     * @param string $ActionText <p>控制数字人的动作</p>
     * @param boolean $Interrupt <p>是否打断前面的对话</p><p>枚举值：</p><ul><li>ture： 打断</li><li>false： 不打断</li></ul><p>默认值：false</p>
     * @param string $Voice <p>TTS 音色，必须传入 MiniMax 支持的VoiceId</p>
     * @param string $Speed <p>语速</p>
     * @param boolean $EnableLLM <p>是否使用大模型，如果不使用，则数字人会口播该文本；如果使用，则数字人会根据文本内容进行回复</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("Text",$param) and $param["Text"] !== null) {
            $this->Text = $param["Text"];
        }

        if (array_key_exists("AudioUrl",$param) and $param["AudioUrl"] !== null) {
            $this->AudioUrl = $param["AudioUrl"];
        }

        if (array_key_exists("ActionText",$param) and $param["ActionText"] !== null) {
            $this->ActionText = $param["ActionText"];
        }

        if (array_key_exists("Interrupt",$param) and $param["Interrupt"] !== null) {
            $this->Interrupt = $param["Interrupt"];
        }

        if (array_key_exists("Voice",$param) and $param["Voice"] !== null) {
            $this->Voice = $param["Voice"];
        }

        if (array_key_exists("Speed",$param) and $param["Speed"] !== null) {
            $this->Speed = $param["Speed"];
        }

        if (array_key_exists("EnableLLM",$param) and $param["EnableLLM"] !== null) {
            $this->EnableLLM = $param["EnableLLM"];
        }
    }
}
