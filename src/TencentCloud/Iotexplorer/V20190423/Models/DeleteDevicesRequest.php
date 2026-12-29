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
namespace TencentCloud\Iotexplorer\V20190423\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteDevices请求参数结构体
 *
 * @method array getDevicesItems() 获取<p>多个设备标识</p>
 * @method void setDevicesItems(array $DevicesItems) 设置<p>多个设备标识</p>
 */
class DeleteDevicesRequest extends AbstractModel
{
    /**
     * @var array <p>多个设备标识</p>
     */
    public $DevicesItems;

    /**
     * @param array $DevicesItems <p>多个设备标识</p>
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
        if (array_key_exists("DevicesItems",$param) and $param["DevicesItems"] !== null) {
            $this->DevicesItems = [];
            foreach ($param["DevicesItems"] as $key => $value){
                $obj = new DevicesItem();
                $obj->deserialize($value);
                array_push($this->DevicesItems, $obj);
            }
        }
    }
}
