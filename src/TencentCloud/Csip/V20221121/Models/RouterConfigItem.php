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
 * 按接入方式分组的 CKafka 路由配置
 *
 * @method integer getAccessMethod() 获取CKafka 接入方式
枚举值：
1：公网域名接入
2：支撑环境接入
4：VPC 内部路由接入
 * @method void setAccessMethod(integer $AccessMethod) 设置CKafka 接入方式
枚举值：
1：公网域名接入
2：支撑环境接入
4：VPC 内部路由接入
 * @method array getVipList() 获取该接入方式对应的 CKafka 接入地址列表
 * @method void setVipList(array $VipList) 设置该接入方式对应的 CKafka 接入地址列表
 */
class RouterConfigItem extends AbstractModel
{
    /**
     * @var integer CKafka 接入方式
枚举值：
1：公网域名接入
2：支撑环境接入
4：VPC 内部路由接入
     */
    public $AccessMethod;

    /**
     * @var array 该接入方式对应的 CKafka 接入地址列表
     */
    public $VipList;

    /**
     * @param integer $AccessMethod CKafka 接入方式
枚举值：
1：公网域名接入
2：支撑环境接入
4：VPC 内部路由接入
     * @param array $VipList 该接入方式对应的 CKafka 接入地址列表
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
        if (array_key_exists("AccessMethod",$param) and $param["AccessMethod"] !== null) {
            $this->AccessMethod = $param["AccessMethod"];
        }

        if (array_key_exists("VipList",$param) and $param["VipList"] !== null) {
            $this->VipList = [];
            foreach ($param["VipList"] as $key => $value){
                $obj = new VipConfigItem();
                $obj->deserialize($value);
                array_push($this->VipList, $obj);
            }
        }
    }
}
