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
 * <p>SaleRegionInfo 售卖地域信息</p>
 *
 * @method string getRegion() 获取<p>地域标识，如 ap-guangzhou</p>
 * @method void setRegion(string $Region) 设置<p>地域标识，如 ap-guangzhou</p>
 * @method string getRegionName() 获取<p>地域名称，如 广州地域</p>
 * @method void setRegionName(string $RegionName) 设置<p>地域名称，如 广州地域</p>
 * @method integer getEnable() 获取<p>地域是否开放售卖。取值：1-可售卖，0-不可售卖</p>
 * @method void setEnable(integer $Enable) 设置<p>地域是否开放售卖。取值：1-可售卖，0-不可售卖</p>
 * @method array getZoneList() 获取<p>该地域下的可用区列表，仅包含已开放售卖的可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setZoneList(array $ZoneList) 设置<p>该地域下的可用区列表，仅包含已开放售卖的可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SaleRegionInfo extends AbstractModel
{
    /**
     * @var string <p>地域标识，如 ap-guangzhou</p>
     */
    public $Region;

    /**
     * @var string <p>地域名称，如 广州地域</p>
     */
    public $RegionName;

    /**
     * @var integer <p>地域是否开放售卖。取值：1-可售卖，0-不可售卖</p>
     */
    public $Enable;

    /**
     * @var array <p>该地域下的可用区列表，仅包含已开放售卖的可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ZoneList;

    /**
     * @param string $Region <p>地域标识，如 ap-guangzhou</p>
     * @param string $RegionName <p>地域名称，如 广州地域</p>
     * @param integer $Enable <p>地域是否开放售卖。取值：1-可售卖，0-不可售卖</p>
     * @param array $ZoneList <p>该地域下的可用区列表，仅包含已开放售卖的可用区</p>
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
        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("RegionName",$param) and $param["RegionName"] !== null) {
            $this->RegionName = $param["RegionName"];
        }

        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
        }

        if (array_key_exists("ZoneList",$param) and $param["ZoneList"] !== null) {
            $this->ZoneList = [];
            foreach ($param["ZoneList"] as $key => $value){
                $obj = new SaleZoneInfo();
                $obj->deserialize($value);
                array_push($this->ZoneList, $obj);
            }
        }
    }
}
