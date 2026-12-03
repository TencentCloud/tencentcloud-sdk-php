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
 * 评测日志参数
 *
 * @method string getService() 获取查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setService(string $Service) 设置查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getServiceId() 获取查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setServiceId(string $ServiceId) 设置查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceType() 获取查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceType(string $InstanceType) 设置查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceId() 获取查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceId(string $InstanceId) 设置查询用字段
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStartTime() 获取查询起始时间
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStartTime(string $StartTime) 设置查询起始时间
注意：此字段可能返回 null，表示取不到有效值。
 */
class LogParam extends AbstractModel
{
    /**
     * @var string 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Service;

    /**
     * @var string 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ServiceId;

    /**
     * @var string 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceType;

    /**
     * @var string 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceId;

    /**
     * @var string 查询起始时间
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StartTime;

    /**
     * @param string $Service 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ServiceId 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceType 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceId 查询用字段
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StartTime 查询起始时间
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Service",$param) and $param["Service"] !== null) {
            $this->Service = $param["Service"];
        }

        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }
    }
}
