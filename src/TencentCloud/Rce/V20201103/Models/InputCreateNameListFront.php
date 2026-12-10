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
namespace TencentCloud\Rce\V20201103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 创建黑白名单入参
 *
 * @method string getListName() 获取<p>名单名称</p>
 * @method void setListName(string $ListName) 设置<p>名单名称</p>
 * @method integer getListType() 获取<p>名单类型 [1 黑名单 2白名单]</p>
 * @method void setListType(integer $ListType) 设置<p>名单类型 [1 黑名单 2白名单]</p>
 * @method integer getDataType() 获取<p>数据类型</p><p>枚举值：</p><ul><li>1： 手机号</li><li>2： qqOpenId</li><li>3： wechatOpenId</li><li>4： ip</li><li>6： idfa</li><li>7： imei</li></ul>
 * @method void setDataType(integer $DataType) 设置<p>数据类型</p><p>枚举值：</p><ul><li>1： 手机号</li><li>2： qqOpenId</li><li>3： wechatOpenId</li><li>4： ip</li><li>6： idfa</li><li>7： imei</li></ul>
 * @method string getRemark() 获取<p>描述</p>
 * @method void setRemark(string $Remark) 设置<p>描述</p>
 * @method integer getEncryptionType() 获取<p>加密类型[0 无需加密 1 MD5加密 2 SHA256加密]</p>
 * @method void setEncryptionType(integer $EncryptionType) 设置<p>加密类型[0 无需加密 1 MD5加密 2 SHA256加密]</p>
 * @method string getSceneCode() 获取<p>场景Code，all_scene代表全部场景</p>
 * @method void setSceneCode(string $SceneCode) 设置<p>场景Code，all_scene代表全部场景</p>
 */
class InputCreateNameListFront extends AbstractModel
{
    /**
     * @var string <p>名单名称</p>
     */
    public $ListName;

    /**
     * @var integer <p>名单类型 [1 黑名单 2白名单]</p>
     */
    public $ListType;

    /**
     * @var integer <p>数据类型</p><p>枚举值：</p><ul><li>1： 手机号</li><li>2： qqOpenId</li><li>3： wechatOpenId</li><li>4： ip</li><li>6： idfa</li><li>7： imei</li></ul>
     */
    public $DataType;

    /**
     * @var string <p>描述</p>
     */
    public $Remark;

    /**
     * @var integer <p>加密类型[0 无需加密 1 MD5加密 2 SHA256加密]</p>
     */
    public $EncryptionType;

    /**
     * @var string <p>场景Code，all_scene代表全部场景</p>
     */
    public $SceneCode;

    /**
     * @param string $ListName <p>名单名称</p>
     * @param integer $ListType <p>名单类型 [1 黑名单 2白名单]</p>
     * @param integer $DataType <p>数据类型</p><p>枚举值：</p><ul><li>1： 手机号</li><li>2： qqOpenId</li><li>3： wechatOpenId</li><li>4： ip</li><li>6： idfa</li><li>7： imei</li></ul>
     * @param string $Remark <p>描述</p>
     * @param integer $EncryptionType <p>加密类型[0 无需加密 1 MD5加密 2 SHA256加密]</p>
     * @param string $SceneCode <p>场景Code，all_scene代表全部场景</p>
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
        if (array_key_exists("ListName",$param) and $param["ListName"] !== null) {
            $this->ListName = $param["ListName"];
        }

        if (array_key_exists("ListType",$param) and $param["ListType"] !== null) {
            $this->ListType = $param["ListType"];
        }

        if (array_key_exists("DataType",$param) and $param["DataType"] !== null) {
            $this->DataType = $param["DataType"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("EncryptionType",$param) and $param["EncryptionType"] !== null) {
            $this->EncryptionType = $param["EncryptionType"];
        }

        if (array_key_exists("SceneCode",$param) and $param["SceneCode"] !== null) {
            $this->SceneCode = $param["SceneCode"];
        }
    }
}
