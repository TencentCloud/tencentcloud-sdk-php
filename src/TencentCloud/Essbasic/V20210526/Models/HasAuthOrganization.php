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
namespace TencentCloud\Essbasic\V20210526\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 授权企业列表（目前仅用于“企业“授权签” -> 合作企业授权”）
 *
 * @method string getOrganizationOpenId() 获取<p>授权企业openid，</p>
 * @method void setOrganizationOpenId(string $OrganizationOpenId) 设置<p>授权企业openid，</p>
 * @method string getOrganizationName() 获取<p>授权企业名称</p>
 * @method void setOrganizationName(string $OrganizationName) 设置<p>授权企业名称</p>
 * @method string getAuthorizedOrganizationOpenId() 获取<p>被授权企业openid，</p>
 * @method void setAuthorizedOrganizationOpenId(string $AuthorizedOrganizationOpenId) 设置<p>被授权企业openid，</p>
 * @method string getAuthorizedOrganizationName() 获取<p>被授权企业名称</p>
 * @method void setAuthorizedOrganizationName(string $AuthorizedOrganizationName) 设置<p>被授权企业名称</p>
 * @method integer getAuthorizeTime() 获取<p>授权时间，格式为时间戳，单位s</p>
 * @method void setAuthorizeTime(integer $AuthorizeTime) 设置<p>授权时间，格式为时间戳，单位s</p>
 * @method array getSealIds() 获取<p>授权印章id（仅当授权方式为印章授权时有值）</p>
 * @method void setSealIds(array $SealIds) 设置<p>授权印章id（仅当授权方式为印章授权时有值）</p>
 * @method array getSealTypes() 获取<p>授权印章类型（仅当授权方式为印章类型授权时有值）</p>
 * @method void setSealTypes(array $SealTypes) 设置<p>授权印章类型（仅当授权方式为印章类型授权时有值）</p>
 */
class HasAuthOrganization extends AbstractModel
{
    /**
     * @var string <p>授权企业openid，</p>
     */
    public $OrganizationOpenId;

    /**
     * @var string <p>授权企业名称</p>
     */
    public $OrganizationName;

    /**
     * @var string <p>被授权企业openid，</p>
     */
    public $AuthorizedOrganizationOpenId;

    /**
     * @var string <p>被授权企业名称</p>
     */
    public $AuthorizedOrganizationName;

    /**
     * @var integer <p>授权时间，格式为时间戳，单位s</p>
     */
    public $AuthorizeTime;

    /**
     * @var array <p>授权印章id（仅当授权方式为印章授权时有值）</p>
     */
    public $SealIds;

    /**
     * @var array <p>授权印章类型（仅当授权方式为印章类型授权时有值）</p>
     */
    public $SealTypes;

    /**
     * @param string $OrganizationOpenId <p>授权企业openid，</p>
     * @param string $OrganizationName <p>授权企业名称</p>
     * @param string $AuthorizedOrganizationOpenId <p>被授权企业openid，</p>
     * @param string $AuthorizedOrganizationName <p>被授权企业名称</p>
     * @param integer $AuthorizeTime <p>授权时间，格式为时间戳，单位s</p>
     * @param array $SealIds <p>授权印章id（仅当授权方式为印章授权时有值）</p>
     * @param array $SealTypes <p>授权印章类型（仅当授权方式为印章类型授权时有值）</p>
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
        if (array_key_exists("OrganizationOpenId",$param) and $param["OrganizationOpenId"] !== null) {
            $this->OrganizationOpenId = $param["OrganizationOpenId"];
        }

        if (array_key_exists("OrganizationName",$param) and $param["OrganizationName"] !== null) {
            $this->OrganizationName = $param["OrganizationName"];
        }

        if (array_key_exists("AuthorizedOrganizationOpenId",$param) and $param["AuthorizedOrganizationOpenId"] !== null) {
            $this->AuthorizedOrganizationOpenId = $param["AuthorizedOrganizationOpenId"];
        }

        if (array_key_exists("AuthorizedOrganizationName",$param) and $param["AuthorizedOrganizationName"] !== null) {
            $this->AuthorizedOrganizationName = $param["AuthorizedOrganizationName"];
        }

        if (array_key_exists("AuthorizeTime",$param) and $param["AuthorizeTime"] !== null) {
            $this->AuthorizeTime = $param["AuthorizeTime"];
        }

        if (array_key_exists("SealIds",$param) and $param["SealIds"] !== null) {
            $this->SealIds = $param["SealIds"];
        }

        if (array_key_exists("SealTypes",$param) and $param["SealTypes"] !== null) {
            $this->SealTypes = $param["SealTypes"];
        }
    }
}
