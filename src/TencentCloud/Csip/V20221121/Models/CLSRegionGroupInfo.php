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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * cls日志地域分组信息
 *
 * @method string getGroup() 获取<p>地区组名</p>
 * @method void setGroup(string $Group) 设置<p>地区组名</p>
 * @method array getStoreRegions() 获取<p>地域信息</p>
 * @method void setStoreRegions(array $StoreRegions) 设置<p>地域信息</p>
 */
class CLSRegionGroupInfo extends AbstractModel
{
    /**
     * @var string <p>地区组名</p>
     */
    public $Group;

    /**
     * @var array <p>地域信息</p>
     */
    public $StoreRegions;

    /**
     * @param string $Group <p>地区组名</p>
     * @param array $StoreRegions <p>地域信息</p>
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
        if (array_key_exists("Group",$param) and $param["Group"] !== null) {
            $this->Group = $param["Group"];
        }

        if (array_key_exists("StoreRegions",$param) and $param["StoreRegions"] !== null) {
            $this->StoreRegions = [];
            foreach ($param["StoreRegions"] as $key => $value){
                $obj = new CLSRegionInfo();
                $obj->deserialize($value);
                array_push($this->StoreRegions, $obj);
            }
        }
    }
}
