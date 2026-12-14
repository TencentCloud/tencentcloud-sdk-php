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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 视频形象信息
 *
 * @method array getSrcImages() 获取<p>源人脸数组。需输入该人物的全部参考图（同一个人的不同角度/表情）。</p>
 * @method void setSrcImages(array $SrcImages) 设置<p>源人脸数组。需输入该人物的全部参考图（同一个人的不同角度/表情）。</p>
 * @method string getDstImage() 获取<p>目标人脸图。</p>
 * @method void setDstImage(string $DstImage) 设置<p>目标人脸图。</p>
 */
class FaceSwapPerson extends AbstractModel
{
    /**
     * @var array <p>源人脸数组。需输入该人物的全部参考图（同一个人的不同角度/表情）。</p>
     */
    public $SrcImages;

    /**
     * @var string <p>目标人脸图。</p>
     */
    public $DstImage;

    /**
     * @param array $SrcImages <p>源人脸数组。需输入该人物的全部参考图（同一个人的不同角度/表情）。</p>
     * @param string $DstImage <p>目标人脸图。</p>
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
        if (array_key_exists("SrcImages",$param) and $param["SrcImages"] !== null) {
            $this->SrcImages = $param["SrcImages"];
        }

        if (array_key_exists("DstImage",$param) and $param["DstImage"] !== null) {
            $this->DstImage = $param["DstImage"];
        }
    }
}
