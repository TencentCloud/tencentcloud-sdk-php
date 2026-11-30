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
 * SendAvatarRealtimeText返回参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，通常是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，通常是待编辑的直播流的源ID</p>
 * @method string getLiveId() 获取<p>实时编辑会话ID</p>
 * @method void setLiveId(string $LiveId) 设置<p>实时编辑会话ID</p>
 * @method string getAudioUrl() 获取<p>数字人口播的音频链接</p>
 * @method void setAudioUrl(string $AudioUrl) 设置<p>数字人口播的音频链接</p>
 * @method integer getDurationMs() 获取<p>本次数字人口播时长</p><p>单位：ms</p>
 * @method void setDurationMs(integer $DurationMs) 设置<p>本次数字人口播时长</p><p>单位：ms</p>
 * @method string getQuestion() 获取<p>选用大模型时的问题</p>
 * @method void setQuestion(string $Question) 设置<p>选用大模型时的问题</p>
 * @method string getAnswer() 获取<p>选用大模型时的答案</p>
 * @method void setAnswer(string $Answer) 设置<p>选用大模型时的答案</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class SendAvatarRealtimeTextResponse extends AbstractModel
{
    /**
     * @var string <p>通道ID，通常是待编辑的直播流的源ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>实时编辑会话ID</p>
     */
    public $LiveId;

    /**
     * @var string <p>数字人口播的音频链接</p>
     */
    public $AudioUrl;

    /**
     * @var integer <p>本次数字人口播时长</p><p>单位：ms</p>
     */
    public $DurationMs;

    /**
     * @var string <p>选用大模型时的问题</p>
     */
    public $Question;

    /**
     * @var string <p>选用大模型时的答案</p>
     */
    public $Answer;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ChannelId <p>通道ID，通常是待编辑的直播流的源ID</p>
     * @param string $LiveId <p>实时编辑会话ID</p>
     * @param string $AudioUrl <p>数字人口播的音频链接</p>
     * @param integer $DurationMs <p>本次数字人口播时长</p><p>单位：ms</p>
     * @param string $Question <p>选用大模型时的问题</p>
     * @param string $Answer <p>选用大模型时的答案</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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

        if (array_key_exists("LiveId",$param) and $param["LiveId"] !== null) {
            $this->LiveId = $param["LiveId"];
        }

        if (array_key_exists("AudioUrl",$param) and $param["AudioUrl"] !== null) {
            $this->AudioUrl = $param["AudioUrl"];
        }

        if (array_key_exists("DurationMs",$param) and $param["DurationMs"] !== null) {
            $this->DurationMs = $param["DurationMs"];
        }

        if (array_key_exists("Question",$param) and $param["Question"] !== null) {
            $this->Question = $param["Question"];
        }

        if (array_key_exists("Answer",$param) and $param["Answer"] !== null) {
            $this->Answer = $param["Answer"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
