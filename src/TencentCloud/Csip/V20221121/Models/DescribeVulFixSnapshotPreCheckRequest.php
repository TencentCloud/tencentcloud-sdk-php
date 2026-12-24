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
 * DescribeVulFixSnapshotPreCheck请求参数结构体
 *
 * @method array getFixItems() 获取<p>修复项列表，用于确定本次实际选择的主机范围<br>入参限制：最多100项，总实例数不超过5000</p>
 * @method void setFixItems(array $FixItems) 设置<p>修复项列表，用于确定本次实际选择的主机范围<br>入参限制：最多100项，总实例数不超过5000</p>
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 */
class DescribeVulFixSnapshotPreCheckRequest extends AbstractModel
{
    /**
     * @var array <p>修复项列表，用于确定本次实际选择的主机范围<br>入参限制：最多100项，总实例数不超过5000</p>
     */
    public $FixItems;

    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @param array $FixItems <p>修复项列表，用于确定本次实际选择的主机范围<br>入参限制：最多100项，总实例数不超过5000</p>
     * @param array $MemberId <p>集团账号的成员id</p>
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
        if (array_key_exists("FixItems",$param) and $param["FixItems"] !== null) {
            $this->FixItems = [];
            foreach ($param["FixItems"] as $key => $value){
                $obj = new VulFixItem();
                $obj->deserialize($value);
                array_push($this->FixItems, $obj);
            }
        }

        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }
    }
}
