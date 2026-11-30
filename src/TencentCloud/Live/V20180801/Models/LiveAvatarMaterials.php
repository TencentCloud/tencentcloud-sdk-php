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
 * 一些素材库，用于实时会话过程中增加参考图等
 *
 * @method string getImageUri() 获取<p>切换场景所需要的参考图</p>
 * @method void setImageUri(string $ImageUri) 设置<p>切换场景所需要的参考图</p>
 * @method string getImageId() 获取<p>每张参考图的唯一标识，由调用方自己定义，核心作用是后续能定点移除这张图</p>
 * @method void setImageId(string $ImageId) 设置<p>每张参考图的唯一标识，由调用方自己定义，核心作用是后续能定点移除这张图</p>
 * @method string getKind() 获取<p>切换场景的类型</p><p>枚举值：</p><ul><li>object： 加手持物或者道具</li><li>garment： 换装</li><li>background： 换背景</li></ul><p>默认值：为空，表示服务端自动识别</p>
 * @method void setKind(string $Kind) 设置<p>切换场景的类型</p><p>枚举值：</p><ul><li>object： 加手持物或者道具</li><li>garment： 换装</li><li>background： 换背景</li></ul><p>默认值：为空，表示服务端自动识别</p>
 * @method string getUserText() 获取<p>切换场景，配合参考图，更好的呈现效果</p>
 * @method void setUserText(string $UserText) 设置<p>切换场景，配合参考图，更好的呈现效果</p>
 */
class LiveAvatarMaterials extends AbstractModel
{
    /**
     * @var string <p>切换场景所需要的参考图</p>
     */
    public $ImageUri;

    /**
     * @var string <p>每张参考图的唯一标识，由调用方自己定义，核心作用是后续能定点移除这张图</p>
     */
    public $ImageId;

    /**
     * @var string <p>切换场景的类型</p><p>枚举值：</p><ul><li>object： 加手持物或者道具</li><li>garment： 换装</li><li>background： 换背景</li></ul><p>默认值：为空，表示服务端自动识别</p>
     */
    public $Kind;

    /**
     * @var string <p>切换场景，配合参考图，更好的呈现效果</p>
     */
    public $UserText;

    /**
     * @param string $ImageUri <p>切换场景所需要的参考图</p>
     * @param string $ImageId <p>每张参考图的唯一标识，由调用方自己定义，核心作用是后续能定点移除这张图</p>
     * @param string $Kind <p>切换场景的类型</p><p>枚举值：</p><ul><li>object： 加手持物或者道具</li><li>garment： 换装</li><li>background： 换背景</li></ul><p>默认值：为空，表示服务端自动识别</p>
     * @param string $UserText <p>切换场景，配合参考图，更好的呈现效果</p>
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
        if (array_key_exists("ImageUri",$param) and $param["ImageUri"] !== null) {
            $this->ImageUri = $param["ImageUri"];
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("Kind",$param) and $param["Kind"] !== null) {
            $this->Kind = $param["Kind"];
        }

        if (array_key_exists("UserText",$param) and $param["UserText"] !== null) {
            $this->UserText = $param["UserText"];
        }
    }
}
