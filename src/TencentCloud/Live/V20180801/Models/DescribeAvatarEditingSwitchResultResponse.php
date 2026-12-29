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
 * DescribeAvatarEditingSwitchResult返回参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，通常是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，通常是待编辑的直播流的源ID</p>
 * @method string getLiveId() 获取<p>实时编辑会话ID</p>
 * @method void setLiveId(string $LiveId) 设置<p>实时编辑会话ID</p>
 * @method string getStatus() 获取<p>实时会话流的状态</p><p>枚举值：</p><ul><li>pending： 已受理</li><li>success： 成功</li><li>failed： 失败</li><li>timeout： 超时</li><li>not_found： 无该 SwitchId</li></ul>
 * @method void setStatus(string $Status) 设置<p>实时会话流的状态</p><p>枚举值：</p><ul><li>pending： 已受理</li><li>success： 成功</li><li>failed： 失败</li><li>timeout： 超时</li><li>not_found： 无该 SwitchId</li></ul>
 * @method string getCode() 获取<p>业务失败码</p><p>为空，表示成功</p>
 * @method void setCode(string $Code) 设置<p>业务失败码</p><p>为空，表示成功</p>
 * @method string getMessage() 获取<p>失败原因</p><p>成功时为空</p>
 * @method void setMessage(string $Message) 设置<p>失败原因</p><p>成功时为空</p>
 * @method string getSeqId() 获取<p>该连接上发出的信令ID</p>
 * @method void setSeqId(string $SeqId) 设置<p>该连接上发出的信令ID</p>
 * @method string getConnId() 获取<p>该连接版本号</p>
 * @method void setConnId(string $ConnId) 设置<p>该连接版本号</p>
 * @method string getSubmitTime() 获取<p>提交时间</p>
 * @method void setSubmitTime(string $SubmitTime) 设置<p>提交时间</p>
 * @method string getFinishTime() 获取<p>任务完成的时间</p>
 * @method void setFinishTime(string $FinishTime) 设置<p>任务完成的时间</p>
 * @method string getSwitchId() 获取<p>生成的编辑 ID</p>
 * @method void setSwitchId(string $SwitchId) 设置<p>生成的编辑 ID</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAvatarEditingSwitchResultResponse extends AbstractModel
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
     * @var string <p>实时会话流的状态</p><p>枚举值：</p><ul><li>pending： 已受理</li><li>success： 成功</li><li>failed： 失败</li><li>timeout： 超时</li><li>not_found： 无该 SwitchId</li></ul>
     */
    public $Status;

    /**
     * @var string <p>业务失败码</p><p>为空，表示成功</p>
     */
    public $Code;

    /**
     * @var string <p>失败原因</p><p>成功时为空</p>
     */
    public $Message;

    /**
     * @var string <p>该连接上发出的信令ID</p>
     */
    public $SeqId;

    /**
     * @var string <p>该连接版本号</p>
     */
    public $ConnId;

    /**
     * @var string <p>提交时间</p>
     */
    public $SubmitTime;

    /**
     * @var string <p>任务完成的时间</p>
     */
    public $FinishTime;

    /**
     * @var string <p>生成的编辑 ID</p>
     */
    public $SwitchId;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ChannelId <p>通道ID，通常是待编辑的直播流的源ID</p>
     * @param string $LiveId <p>实时编辑会话ID</p>
     * @param string $Status <p>实时会话流的状态</p><p>枚举值：</p><ul><li>pending： 已受理</li><li>success： 成功</li><li>failed： 失败</li><li>timeout： 超时</li><li>not_found： 无该 SwitchId</li></ul>
     * @param string $Code <p>业务失败码</p><p>为空，表示成功</p>
     * @param string $Message <p>失败原因</p><p>成功时为空</p>
     * @param string $SeqId <p>该连接上发出的信令ID</p>
     * @param string $ConnId <p>该连接版本号</p>
     * @param string $SubmitTime <p>提交时间</p>
     * @param string $FinishTime <p>任务完成的时间</p>
     * @param string $SwitchId <p>生成的编辑 ID</p>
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

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Code",$param) and $param["Code"] !== null) {
            $this->Code = $param["Code"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("SeqId",$param) and $param["SeqId"] !== null) {
            $this->SeqId = $param["SeqId"];
        }

        if (array_key_exists("ConnId",$param) and $param["ConnId"] !== null) {
            $this->ConnId = $param["ConnId"];
        }

        if (array_key_exists("SubmitTime",$param) and $param["SubmitTime"] !== null) {
            $this->SubmitTime = $param["SubmitTime"];
        }

        if (array_key_exists("FinishTime",$param) and $param["FinishTime"] !== null) {
            $this->FinishTime = $param["FinishTime"];
        }

        if (array_key_exists("SwitchId",$param) and $param["SwitchId"] !== null) {
            $this->SwitchId = $param["SwitchId"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
