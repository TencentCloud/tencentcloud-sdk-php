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
 * ActivateTWeCallLicense请求参数结构体
 *
 * @method integer getPkgType() 获取<p>微信通话(TWeCall)激活码规格：0-体验套餐；1-基础版；3-高级版；5-纯音频</p><p>枚举值：</p><ul><li>0： 体验套餐</li><li>1： 基础版</li><li>2： 高级版</li><li>5： 纯音频</li></ul>
 * @method void setPkgType(integer $PkgType) 设置<p>微信通话(TWeCall)激活码规格：0-体验套餐；1-基础版；3-高级版；5-纯音频</p><p>枚举值：</p><ul><li>0： 体验套餐</li><li>1： 基础版</li><li>2： 高级版</li><li>5： 纯音频</li></ul>
 * @method string getMiniProgramAppId() 获取<p>参数已弃用，不用传参</p>
 * @method void setMiniProgramAppId(string $MiniProgramAppId) 设置<p>参数已弃用，不用传参</p>
 * @method array getDeviceList() 获取<p>待激活的微信通话服务设备列表。每一个Sn必须是在平台创建的产品ID_设备名称的组合</p>
 * @method void setDeviceList(array $DeviceList) 设置<p>待激活的微信通话服务设备列表。每一个Sn必须是在平台创建的产品ID_设备名称的组合</p>
 */
class ActivateTWeCallLicenseRequest extends AbstractModel
{
    /**
     * @var integer <p>微信通话(TWeCall)激活码规格：0-体验套餐；1-基础版；3-高级版；5-纯音频</p><p>枚举值：</p><ul><li>0： 体验套餐</li><li>1： 基础版</li><li>2： 高级版</li><li>5： 纯音频</li></ul>
     */
    public $PkgType;

    /**
     * @var string <p>参数已弃用，不用传参</p>
     * @deprecated
     */
    public $MiniProgramAppId;

    /**
     * @var array <p>待激活的微信通话服务设备列表。每一个Sn必须是在平台创建的产品ID_设备名称的组合</p>
     */
    public $DeviceList;

    /**
     * @param integer $PkgType <p>微信通话(TWeCall)激活码规格：0-体验套餐；1-基础版；3-高级版；5-纯音频</p><p>枚举值：</p><ul><li>0： 体验套餐</li><li>1： 基础版</li><li>2： 高级版</li><li>5： 纯音频</li></ul>
     * @param string $MiniProgramAppId <p>参数已弃用，不用传参</p>
     * @param array $DeviceList <p>待激活的微信通话服务设备列表。每一个Sn必须是在平台创建的产品ID_设备名称的组合</p>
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
        if (array_key_exists("PkgType",$param) and $param["PkgType"] !== null) {
            $this->PkgType = $param["PkgType"];
        }

        if (array_key_exists("MiniProgramAppId",$param) and $param["MiniProgramAppId"] !== null) {
            $this->MiniProgramAppId = $param["MiniProgramAppId"];
        }

        if (array_key_exists("DeviceList",$param) and $param["DeviceList"] !== null) {
            $this->DeviceList = [];
            foreach ($param["DeviceList"] as $key => $value){
                $obj = new TWeCallInfo();
                $obj->deserialize($value);
                array_push($this->DeviceList, $obj);
            }
        }
    }
}
