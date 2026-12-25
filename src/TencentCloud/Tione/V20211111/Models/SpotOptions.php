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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 竞价实例购买选项
 *
 * @method string getMaxPrice() 获取最高价格
 * @method void setMaxPrice(string $MaxPrice) 设置最高价格
 * @method string getSpotInstanceType() 获取竞价类型
 * @method void setSpotInstanceType(string $SpotInstanceType) 设置竞价类型
 */
class SpotOptions extends AbstractModel
{
    /**
     * @var string 最高价格
     */
    public $MaxPrice;

    /**
     * @var string 竞价类型
     */
    public $SpotInstanceType;

    /**
     * @param string $MaxPrice 最高价格
     * @param string $SpotInstanceType 竞价类型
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
        if (array_key_exists("MaxPrice",$param) and $param["MaxPrice"] !== null) {
            $this->MaxPrice = $param["MaxPrice"];
        }

        if (array_key_exists("SpotInstanceType",$param) and $param["SpotInstanceType"] !== null) {
            $this->SpotInstanceType = $param["SpotInstanceType"];
        }
    }
}
