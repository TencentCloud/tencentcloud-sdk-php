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
namespace TencentCloud\Cloudapp\V20220530\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 资源包license信息
 *
 * @method string getLicenseId() 获取<p>licenseID</p>
 * @method void setLicenseId(string $LicenseId) 设置<p>licenseID</p>
 * @method string getActivationDate() 获取<p>激活时间</p>
 * @method void setActivationDate(string $ActivationDate) 设置<p>激活时间</p>
 * @method string getExpirationDate() 获取<p>过期时间</p>
 * @method void setExpirationDate(string $ExpirationDate) 设置<p>过期时间</p>
 * @method string getStatus() 获取<p>license状态</p><p>枚举值：</p><ul><li>Active： 已激活</li><li>Expired： 已过期</li><li>Isolated： 已隔离</li><li>Destroyed： 已销毁</li></ul>
 * @method void setStatus(string $Status) 设置<p>license状态</p><p>枚举值：</p><ul><li>Active： 已激活</li><li>Expired： 已过期</li><li>Isolated： 已隔离</li><li>Destroyed： 已销毁</li></ul>
 * @method array getAuthorizedSpecification() 获取<p>license规格</p>
 * @method void setAuthorizedSpecification(array $AuthorizedSpecification) 设置<p>license规格</p>
 * @method string getResourceId() 获取<p>资源ID</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源ID</p>
 */
class ResourcePackLicense extends AbstractModel
{
    /**
     * @var string <p>licenseID</p>
     */
    public $LicenseId;

    /**
     * @var string <p>激活时间</p>
     */
    public $ActivationDate;

    /**
     * @var string <p>过期时间</p>
     */
    public $ExpirationDate;

    /**
     * @var string <p>license状态</p><p>枚举值：</p><ul><li>Active： 已激活</li><li>Expired： 已过期</li><li>Isolated： 已隔离</li><li>Destroyed： 已销毁</li></ul>
     */
    public $Status;

    /**
     * @var array <p>license规格</p>
     */
    public $AuthorizedSpecification;

    /**
     * @var string <p>资源ID</p>
     */
    public $ResourceId;

    /**
     * @param string $LicenseId <p>licenseID</p>
     * @param string $ActivationDate <p>激活时间</p>
     * @param string $ExpirationDate <p>过期时间</p>
     * @param string $Status <p>license状态</p><p>枚举值：</p><ul><li>Active： 已激活</li><li>Expired： 已过期</li><li>Isolated： 已隔离</li><li>Destroyed： 已销毁</li></ul>
     * @param array $AuthorizedSpecification <p>license规格</p>
     * @param string $ResourceId <p>资源ID</p>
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
        if (array_key_exists("LicenseId",$param) and $param["LicenseId"] !== null) {
            $this->LicenseId = $param["LicenseId"];
        }

        if (array_key_exists("ActivationDate",$param) and $param["ActivationDate"] !== null) {
            $this->ActivationDate = $param["ActivationDate"];
        }

        if (array_key_exists("ExpirationDate",$param) and $param["ExpirationDate"] !== null) {
            $this->ExpirationDate = $param["ExpirationDate"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("AuthorizedSpecification",$param) and $param["AuthorizedSpecification"] !== null) {
            $this->AuthorizedSpecification = [];
            foreach ($param["AuthorizedSpecification"] as $key => $value){
                $obj = new SaleParam();
                $obj->deserialize($value);
                array_push($this->AuthorizedSpecification, $obj);
            }
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
