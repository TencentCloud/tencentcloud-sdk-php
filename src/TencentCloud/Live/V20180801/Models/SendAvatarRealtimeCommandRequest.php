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
 * SendAvatarRealtimeCommand请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，通常是实时会话直播流ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，通常是实时会话直播流ID</p>
 * @method string getImageUrl() 获取<p>切换形象时的形象图</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>切换形象时的形象图</p>
 * @method string getCommand() 获取<p>实时会话切换形象命令</p><p>枚举值：</p><ul><li>switch_avatar： 切换形象</li><li>baseline_reset： 复位</li></ul>
 * @method void setCommand(string $Command) 设置<p>实时会话切换形象命令</p><p>枚举值：</p><ul><li>switch_avatar： 切换形象</li><li>baseline_reset： 复位</li></ul>
 * @method string getSwitchOnReady() 获取<p>是否形象准备好就切</p><p>枚举值：</p><ul><li>false： 转场视频播完再切</li><li>true： 形象准备就绪就切</li></ul><p>默认值：false</p>
 * @method void setSwitchOnReady(string $SwitchOnReady) 设置<p>是否形象准备好就切</p><p>枚举值：</p><ul><li>false： 转场视频播完再切</li><li>true： 形象准备就绪就切</li></ul><p>默认值：false</p>
 * @method array getSwitchVideos() 获取<p>转场视频</p><p>最大支持十个转场视频</p>
 * @method void setSwitchVideos(array $SwitchVideos) 设置<p>转场视频</p><p>最大支持十个转场视频</p>
 */
class SendAvatarRealtimeCommandRequest extends AbstractModel
{
    /**
     * @var string <p>通道ID，通常是实时会话直播流ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>切换形象时的形象图</p>
     */
    public $ImageUrl;

    /**
     * @var string <p>实时会话切换形象命令</p><p>枚举值：</p><ul><li>switch_avatar： 切换形象</li><li>baseline_reset： 复位</li></ul>
     */
    public $Command;

    /**
     * @var string <p>是否形象准备好就切</p><p>枚举值：</p><ul><li>false： 转场视频播完再切</li><li>true： 形象准备就绪就切</li></ul><p>默认值：false</p>
     */
    public $SwitchOnReady;

    /**
     * @var array <p>转场视频</p><p>最大支持十个转场视频</p>
     */
    public $SwitchVideos;

    /**
     * @param string $ChannelId <p>通道ID，通常是实时会话直播流ID</p>
     * @param string $ImageUrl <p>切换形象时的形象图</p>
     * @param string $Command <p>实时会话切换形象命令</p><p>枚举值：</p><ul><li>switch_avatar： 切换形象</li><li>baseline_reset： 复位</li></ul>
     * @param string $SwitchOnReady <p>是否形象准备好就切</p><p>枚举值：</p><ul><li>false： 转场视频播完再切</li><li>true： 形象准备就绪就切</li></ul><p>默认值：false</p>
     * @param array $SwitchVideos <p>转场视频</p><p>最大支持十个转场视频</p>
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

        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("SwitchOnReady",$param) and $param["SwitchOnReady"] !== null) {
            $this->SwitchOnReady = $param["SwitchOnReady"];
        }

        if (array_key_exists("SwitchVideos",$param) and $param["SwitchVideos"] !== null) {
            $this->SwitchVideos = $param["SwitchVideos"];
        }
    }
}
