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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 计算资源接入方式信息
 *
 * @method string getAccessConnectionDetail() 获取接入连接详情
 * @method void setAccessConnectionDetail(string $AccessConnectionDetail) 设置接入连接详情
 * @method integer getAccessType() 获取接入方式类型。枚举值：0（未指定）、1（引擎 JDBC 连接）、2（引擎 ODBC 连接）
 * @method void setAccessType(integer $AccessType) 设置接入方式类型。枚举值：0（未指定）、1（引擎 JDBC 连接）、2（引擎 ODBC 连接）
 */
class ComputeAccessInfo extends AbstractModel
{
    /**
     * @var string 接入连接详情
     */
    public $AccessConnectionDetail;

    /**
     * @var integer 接入方式类型。枚举值：0（未指定）、1（引擎 JDBC 连接）、2（引擎 ODBC 连接）
     */
    public $AccessType;

    /**
     * @param string $AccessConnectionDetail 接入连接详情
     * @param integer $AccessType 接入方式类型。枚举值：0（未指定）、1（引擎 JDBC 连接）、2（引擎 ODBC 连接）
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
        if (array_key_exists("AccessConnectionDetail",$param) and $param["AccessConnectionDetail"] !== null) {
            $this->AccessConnectionDetail = $param["AccessConnectionDetail"];
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }
    }
}
