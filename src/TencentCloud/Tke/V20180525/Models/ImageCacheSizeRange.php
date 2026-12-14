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
namespace TencentCloud\Tke\V20180525\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 手动镜像缓存盘的动态容量区间，单位为 GiB。满足 `10 ≤ Min ≤ Max ≤ 32000`。`Step` 为每次扩容的增量，取值 `1–32000`，省略时默认 `20`。
 *
 * @method integer getMin() 获取<p>动态扩容镜像缓存盘下限</p>
 * @method void setMin(integer $Min) 设置<p>动态扩容镜像缓存盘下限</p>
 * @method integer getMax() 获取<p>动态扩容镜像缓存盘最大值</p>
 * @method void setMax(integer $Max) 设置<p>动态扩容镜像缓存盘最大值</p>
 * @method integer getStep() 获取<p>动态扩容镜像缓存盘每次扩容大小</p>
 * @method void setStep(integer $Step) 设置<p>动态扩容镜像缓存盘每次扩容大小</p>
 */
class ImageCacheSizeRange extends AbstractModel
{
    /**
     * @var integer <p>动态扩容镜像缓存盘下限</p>
     */
    public $Min;

    /**
     * @var integer <p>动态扩容镜像缓存盘最大值</p>
     */
    public $Max;

    /**
     * @var integer <p>动态扩容镜像缓存盘每次扩容大小</p>
     */
    public $Step;

    /**
     * @param integer $Min <p>动态扩容镜像缓存盘下限</p>
     * @param integer $Max <p>动态扩容镜像缓存盘最大值</p>
     * @param integer $Step <p>动态扩容镜像缓存盘每次扩容大小</p>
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
        if (array_key_exists("Min",$param) and $param["Min"] !== null) {
            $this->Min = $param["Min"];
        }

        if (array_key_exists("Max",$param) and $param["Max"] !== null) {
            $this->Max = $param["Max"];
        }

        if (array_key_exists("Step",$param) and $param["Step"] !== null) {
            $this->Step = $param["Step"];
        }
    }
}
