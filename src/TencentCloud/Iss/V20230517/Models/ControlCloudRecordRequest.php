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
namespace TencentCloud\Iss\V20230517\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ControlCloudRecord请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道 ID。</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道 ID。</p>
 * @method string getSession() 获取<p>录像会话 ID，取自 Flv 回放地址中的 session 查询参数。</p><p>参数格式：https://domain/playback/{ChannelId}/record.flv?starttime=1727164597&amp;endtime=1727164770&amp;session={SessionId}&amp;token=<strong>****</strong></p>
 * @method void setSession(string $Session) 设置<p>录像会话 ID，取自 Flv 回放地址中的 session 查询参数。</p><p>参数格式：https://domain/playback/{ChannelId}/record.flv?starttime=1727164597&amp;endtime=1727164770&amp;session={SessionId}&amp;token=<strong>****</strong></p>
 * @method string getControlAction() 获取<p>录像控制操作。取值：play（播放）、pause（暂停）、stop（关闭）。</p>
 * @method void setControlAction(string $ControlAction) 设置<p>录像控制操作。取值：play（播放）、pause（暂停）、stop（关闭）。</p>
 * @method integer getPosition() 获取<p>跳转位置，单位为秒，表示相对录像开始时间的偏移量。取值范围：≥ 0；0 表示从录像开始时间播放。仅当 ControlAction 为 play 时生效，且不可与 Scale 同时传入。</p>
 * @method void setPosition(integer $Position) 设置<p>跳转位置，单位为秒，表示相对录像开始时间的偏移量。取值范围：≥ 0；0 表示从录像开始时间播放。仅当 ControlAction 为 play 时生效，且不可与 Scale 同时传入。</p>
 * @method float getScale() 获取<p>播放倍速。可选值：0.25、0.5、1、2、4、8。仅当 ControlAction 为 play 时生效，且不可与 Position 同时传入。</p>
 * @method void setScale(float $Scale) 设置<p>播放倍速。可选值：0.25、0.5、1、2、4、8。仅当 ControlAction 为 play 时生效，且不可与 Position 同时传入。</p>
 */
class ControlCloudRecordRequest extends AbstractModel
{
    /**
     * @var string <p>通道 ID。</p>
     */
    public $ChannelId;

    /**
     * @var string <p>录像会话 ID，取自 Flv 回放地址中的 session 查询参数。</p><p>参数格式：https://domain/playback/{ChannelId}/record.flv?starttime=1727164597&amp;endtime=1727164770&amp;session={SessionId}&amp;token=<strong>****</strong></p>
     */
    public $Session;

    /**
     * @var string <p>录像控制操作。取值：play（播放）、pause（暂停）、stop（关闭）。</p>
     */
    public $ControlAction;

    /**
     * @var integer <p>跳转位置，单位为秒，表示相对录像开始时间的偏移量。取值范围：≥ 0；0 表示从录像开始时间播放。仅当 ControlAction 为 play 时生效，且不可与 Scale 同时传入。</p>
     */
    public $Position;

    /**
     * @var float <p>播放倍速。可选值：0.25、0.5、1、2、4、8。仅当 ControlAction 为 play 时生效，且不可与 Position 同时传入。</p>
     */
    public $Scale;

    /**
     * @param string $ChannelId <p>通道 ID。</p>
     * @param string $Session <p>录像会话 ID，取自 Flv 回放地址中的 session 查询参数。</p><p>参数格式：https://domain/playback/{ChannelId}/record.flv?starttime=1727164597&amp;endtime=1727164770&amp;session={SessionId}&amp;token=<strong>****</strong></p>
     * @param string $ControlAction <p>录像控制操作。取值：play（播放）、pause（暂停）、stop（关闭）。</p>
     * @param integer $Position <p>跳转位置，单位为秒，表示相对录像开始时间的偏移量。取值范围：≥ 0；0 表示从录像开始时间播放。仅当 ControlAction 为 play 时生效，且不可与 Scale 同时传入。</p>
     * @param float $Scale <p>播放倍速。可选值：0.25、0.5、1、2、4、8。仅当 ControlAction 为 play 时生效，且不可与 Position 同时传入。</p>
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

        if (array_key_exists("Session",$param) and $param["Session"] !== null) {
            $this->Session = $param["Session"];
        }

        if (array_key_exists("ControlAction",$param) and $param["ControlAction"] !== null) {
            $this->ControlAction = $param["ControlAction"];
        }

        if (array_key_exists("Position",$param) and $param["Position"] !== null) {
            $this->Position = $param["Position"];
        }

        if (array_key_exists("Scale",$param) and $param["Scale"] !== null) {
            $this->Scale = $param["Scale"];
        }
    }
}
