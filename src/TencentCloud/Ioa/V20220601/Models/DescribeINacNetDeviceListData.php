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
namespace TencentCloud\Ioa\V20220601\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 获取网络设备列表响应返回数据
 *
 * @method integer getCount() 获取<p>总数</p>
 * @method void setCount(integer $Count) 设置<p>总数</p>
 * @method array getNetDeviceList() 获取<p>网络设备列表</p>
 * @method void setNetDeviceList(array $NetDeviceList) 设置<p>网络设备列表</p>
 * @method array getRadiusList() 获取<p>Radius列表</p>
 * @method void setRadiusList(array $RadiusList) 设置<p>Radius列表</p>
 */
class DescribeINacNetDeviceListData extends AbstractModel
{
    /**
     * @var integer <p>总数</p>
     */
    public $Count;

    /**
     * @var array <p>网络设备列表</p>
     */
    public $NetDeviceList;

    /**
     * @var array <p>Radius列表</p>
     */
    public $RadiusList;

    /**
     * @param integer $Count <p>总数</p>
     * @param array $NetDeviceList <p>网络设备列表</p>
     * @param array $RadiusList <p>Radius列表</p>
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
        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }

        if (array_key_exists("NetDeviceList",$param) and $param["NetDeviceList"] !== null) {
            $this->NetDeviceList = [];
            foreach ($param["NetDeviceList"] as $key => $value){
                $obj = new NetDeviceDetail();
                $obj->deserialize($value);
                array_push($this->NetDeviceList, $obj);
            }
        }

        if (array_key_exists("RadiusList",$param) and $param["RadiusList"] !== null) {
            $this->RadiusList = [];
            foreach ($param["RadiusList"] as $key => $value){
                $obj = new NetDevRadiusInfo();
                $obj->deserialize($value);
                array_push($this->RadiusList, $obj);
            }
        }
    }
}
