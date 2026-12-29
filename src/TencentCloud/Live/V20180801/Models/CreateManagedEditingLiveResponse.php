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
 * CreateManagedEditingLive返回参数结构体
 *
 * @method string getLiveId() 获取<p>实时编辑会话ID</p>
 * @method void setLiveId(string $LiveId) 设置<p>实时编辑会话ID</p>
 * @method string getStatus() 获取<p>实时编辑会话的状态</p><p>枚举值：</p><ul><li>waiting： 等待中</li><li>on_live： 直播中</li><li>ending： 结束中</li><li>ended： 已结束</li><li>prepared： 准备中</li></ul>
 * @method void setStatus(string $Status) 设置<p>实时编辑会话的状态</p><p>枚举值：</p><ul><li>waiting： 等待中</li><li>on_live： 直播中</li><li>ending： 结束中</li><li>ended： 已结束</li><li>prepared： 准备中</li></ul>
 * @method string getChannelId() 获取<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method string getModel() 获取<p>当前使用的模型</p>
 * @method void setModel(string $Model) 设置<p>当前使用的模型</p>
 * @method LiveAvatarRtcInfo getRtc() 获取<p>返回的托管rtc房间信息</p>
 * @method void setRtc(LiveAvatarRtcInfo $Rtc) 设置<p>返回的托管rtc房间信息</p>
 * @method string getRenderUid() 获取<p>渲染端进入RTC 房间时用的用户 ID</p><p>编辑好的视频就是用这个身份发布出来的。要看编辑结果，订阅这个用户的流就行。</p>
 * @method void setRenderUid(string $RenderUid) 设置<p>渲染端进入RTC 房间时用的用户 ID</p><p>编辑好的视频就是用这个身份发布出来的。要看编辑结果，订阅这个用户的流就行。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreateManagedEditingLiveResponse extends AbstractModel
{
    /**
     * @var string <p>实时编辑会话ID</p>
     */
    public $LiveId;

    /**
     * @var string <p>实时编辑会话的状态</p><p>枚举值：</p><ul><li>waiting： 等待中</li><li>on_live： 直播中</li><li>ending： 结束中</li><li>ended： 已结束</li><li>prepared： 准备中</li></ul>
     */
    public $Status;

    /**
     * @var string <p>通道ID，这里是待编辑的直播流的源ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>当前使用的模型</p>
     */
    public $Model;

    /**
     * @var LiveAvatarRtcInfo <p>返回的托管rtc房间信息</p>
     */
    public $Rtc;

    /**
     * @var string <p>渲染端进入RTC 房间时用的用户 ID</p><p>编辑好的视频就是用这个身份发布出来的。要看编辑结果，订阅这个用户的流就行。</p>
     */
    public $RenderUid;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $LiveId <p>实时编辑会话ID</p>
     * @param string $Status <p>实时编辑会话的状态</p><p>枚举值：</p><ul><li>waiting： 等待中</li><li>on_live： 直播中</li><li>ending： 结束中</li><li>ended： 已结束</li><li>prepared： 准备中</li></ul>
     * @param string $ChannelId <p>通道ID，这里是待编辑的直播流的源ID</p>
     * @param string $Model <p>当前使用的模型</p>
     * @param LiveAvatarRtcInfo $Rtc <p>返回的托管rtc房间信息</p>
     * @param string $RenderUid <p>渲染端进入RTC 房间时用的用户 ID</p><p>编辑好的视频就是用这个身份发布出来的。要看编辑结果，订阅这个用户的流就行。</p>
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
        if (array_key_exists("LiveId",$param) and $param["LiveId"] !== null) {
            $this->LiveId = $param["LiveId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ChannelId",$param) and $param["ChannelId"] !== null) {
            $this->ChannelId = $param["ChannelId"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Rtc",$param) and $param["Rtc"] !== null) {
            $this->Rtc = new LiveAvatarRtcInfo();
            $this->Rtc->deserialize($param["Rtc"]);
        }

        if (array_key_exists("RenderUid",$param) and $param["RenderUid"] !== null) {
            $this->RenderUid = $param["RenderUid"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
