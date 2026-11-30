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
 * SwitchAvatarRealtimePrompt请求参数结构体
 *
 * @method string getChannelId() 获取<p>通道ID，通常是待编辑的直播流的源ID</p>
 * @method void setChannelId(string $ChannelId) 设置<p>通道ID，通常是待编辑的直播流的源ID</p>
 * @method string getOpType() 获取<p>动作类型</p><p>枚举值：</p><ul><li>switch： 切换</li><li>remove： 删除</li></ul>
 * @method void setOpType(string $OpType) 设置<p>动作类型</p><p>枚举值：</p><ul><li>switch： 切换</li><li>remove： 删除</li></ul>
 * @method array getImages() 获取<p>切换动作的具体参数</p>
 * @method void setImages(array $Images) 设置<p>切换动作的具体参数</p>
 */
class SwitchAvatarRealtimePromptRequest extends AbstractModel
{
    /**
     * @var string <p>通道ID，通常是待编辑的直播流的源ID</p>
     */
    public $ChannelId;

    /**
     * @var string <p>动作类型</p><p>枚举值：</p><ul><li>switch： 切换</li><li>remove： 删除</li></ul>
     */
    public $OpType;

    /**
     * @var array <p>切换动作的具体参数</p>
     */
    public $Images;

    /**
     * @param string $ChannelId <p>通道ID，通常是待编辑的直播流的源ID</p>
     * @param string $OpType <p>动作类型</p><p>枚举值：</p><ul><li>switch： 切换</li><li>remove： 删除</li></ul>
     * @param array $Images <p>切换动作的具体参数</p>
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

        if (array_key_exists("OpType",$param) and $param["OpType"] !== null) {
            $this->OpType = $param["OpType"];
        }

        if (array_key_exists("Images",$param) and $param["Images"] !== null) {
            $this->Images = [];
            foreach ($param["Images"] as $key => $value){
                $obj = new LiveAvatarMaterials();
                $obj->deserialize($value);
                array_push($this->Images, $obj);
            }
        }
    }
}
