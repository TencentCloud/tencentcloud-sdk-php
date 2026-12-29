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
 * CreateManagedRealtimeSession请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，这里是待编辑的直播流的源ID</p>
 * @method string getImageUrl() 获取<p>各种编辑场景的参考图</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>各种编辑场景的参考图</p>
 * @method string getPersona() 获取<p>数字人的人设</p><p>只指导数字人表现，最多 5 万字</p>
 * @method void setPersona(string $Persona) 设置<p>数字人的人设</p><p>只指导数字人表现，最多 5 万字</p>
 * @method string getIdleMotionEnabled() 获取<p>待机动作：不传则沿用平台默认</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul><p>默认值：true</p>
 * @method void setIdleMotionEnabled(string $IdleMotionEnabled) 设置<p>待机动作：不传则沿用平台默认</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul><p>默认值：true</p>
 * @method string getResolution() 获取<p>输出的分辨率</p><p>枚举值：</p><ul><li>720p： 默认</li><li>1080p： 1080p</li></ul>
 * @method void setResolution(string $Resolution) 设置<p>输出的分辨率</p><p>枚举值：</p><ul><li>720p： 默认</li><li>1080p： 1080p</li></ul>
 * @method array getRtmpUrls() 获取<p>实时会话视频转推的目的地址</p><p>可以为空，最多支持五个</p>
 * @method void setRtmpUrls(array $RtmpUrls) 设置<p>实时会话视频转推的目的地址</p><p>可以为空，最多支持五个</p>
 */
class CreateManagedRealtimeSessionRequest extends AbstractModel
{
    /**
     * @var string <p>通道ID，这里是待编辑的直播流的源ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>各种编辑场景的参考图</p>
     */
    public $ImageUrl;

    /**
     * @var string <p>数字人的人设</p><p>只指导数字人表现，最多 5 万字</p>
     */
    public $Persona;

    /**
     * @var string <p>待机动作：不传则沿用平台默认</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul><p>默认值：true</p>
     */
    public $IdleMotionEnabled;

    /**
     * @var string <p>输出的分辨率</p><p>枚举值：</p><ul><li>720p： 默认</li><li>1080p： 1080p</li></ul>
     */
    public $Resolution;

    /**
     * @var array <p>实时会话视频转推的目的地址</p><p>可以为空，最多支持五个</p>
     */
    public $RtmpUrls;

    /**
     * @param string $ChannelId <p>通道ID，这里是待编辑的直播流的源ID</p>
     * @param string $ImageUrl <p>各种编辑场景的参考图</p>
     * @param string $Persona <p>数字人的人设</p><p>只指导数字人表现，最多 5 万字</p>
     * @param string $IdleMotionEnabled <p>待机动作：不传则沿用平台默认</p><p>枚举值：</p><ul><li>true： 开启</li><li>false： 关闭</li></ul><p>默认值：true</p>
     * @param string $Resolution <p>输出的分辨率</p><p>枚举值：</p><ul><li>720p： 默认</li><li>1080p： 1080p</li></ul>
     * @param array $RtmpUrls <p>实时会话视频转推的目的地址</p><p>可以为空，最多支持五个</p>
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

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = $param["ImageUrl"];
        }

        if (array_key_exists("Persona",$param) and $param["Persona"] !== null) {
            $this->Persona = $param["Persona"];
        }

        if (array_key_exists("IdleMotionEnabled",$param) and $param["IdleMotionEnabled"] !== null) {
            $this->IdleMotionEnabled = $param["IdleMotionEnabled"];
        }

        if (array_key_exists("Resolution",$param) and $param["Resolution"] !== null) {
            $this->Resolution = $param["Resolution"];
        }

        if (array_key_exists("RtmpUrls",$param) and $param["RtmpUrls"] !== null) {
            $this->RtmpUrls = $param["RtmpUrls"];
        }
    }
}
