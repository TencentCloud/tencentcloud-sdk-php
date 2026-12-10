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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * <p>SaleZoneInfo 售卖可用区信息</p>
 *
 * @method string getZone() 获取<p>可用区标识，如 ap-guangzhou-6</p>
 * @method void setZone(string $Zone) 设置<p>可用区标识，如 ap-guangzhou-6</p>
 * @method string getZoneName() 获取<p>可用区名称，如 广州六区</p>
 * @method void setZoneName(string $ZoneName) 设置<p>可用区名称，如 广州六区</p>
 * @method integer getEnable() 获取<p>可用区是否开放售卖。取值：1-可售卖，0-不可售卖</p>
 * @method void setEnable(integer $Enable) 设置<p>可用区是否开放售卖。取值：1-可售卖，0-不可售卖</p>
 * @method array getDiskTypes() 获取<p>该可用区支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。创建实例时 DiskType 只能取本字段返回的值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDiskTypes(array $DiskTypes) 设置<p>该可用区支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。创建实例时 DiskType 只能取本字段返回的值</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SaleZoneInfo extends AbstractModel
{
    /**
     * @var string <p>可用区标识，如 ap-guangzhou-6</p>
     */
    public $Zone;

    /**
     * @var string <p>可用区名称，如 广州六区</p>
     */
    public $ZoneName;

    /**
     * @var integer <p>可用区是否开放售卖。取值：1-可售卖，0-不可售卖</p>
     */
    public $Enable;

    /**
     * @var array <p>该可用区支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。创建实例时 DiskType 只能取本字段返回的值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DiskTypes;

    /**
     * @param string $Zone <p>可用区标识，如 ap-guangzhou-6</p>
     * @param string $ZoneName <p>可用区名称，如 广州六区</p>
     * @param integer $Enable <p>可用区是否开放售卖。取值：1-可售卖，0-不可售卖</p>
     * @param array $DiskTypes <p>该可用区支持的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘。创建实例时 DiskType 只能取本字段返回的值</p>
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
        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("ZoneName",$param) and $param["ZoneName"] !== null) {
            $this->ZoneName = $param["ZoneName"];
        }

        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("DiskTypes",$param) and $param["DiskTypes"] !== null) {
            $this->DiskTypes = $param["DiskTypes"];
        }
    }
}
