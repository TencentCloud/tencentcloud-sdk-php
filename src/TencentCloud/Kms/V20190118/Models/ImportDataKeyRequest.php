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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ImportDataKey请求参数结构体
 *
 * @method string getDataKeyName() 获取<p>数据密钥的名称</p>
 * @method void setDataKeyName(string $DataKeyName) 设置<p>数据密钥的名称</p>
 * @method string getImportKeyMaterial() 获取<p>如果导入的是明文数据密钥，则是base64 转换后的明文数据密钥，  如果导入的是密文数据密钥，则是由KMS GenerateDataKey接口生成的密文数据密钥。</p>
 * @method void setImportKeyMaterial(string $ImportKeyMaterial) 设置<p>如果导入的是明文数据密钥，则是base64 转换后的明文数据密钥，  如果导入的是密文数据密钥，则是由KMS GenerateDataKey接口生成的密文数据密钥。</p>
 * @method integer getImportType() 获取<p>1:密文导入(由KMS接口生成的密文数据密钥)，2:明文导入。</p>
 * @method void setImportType(integer $ImportType) 设置<p>1:密文导入(由KMS接口生成的密文数据密钥)，2:明文导入。</p>
 * @method string getDescription() 获取<p>数据密钥 的描述，最大100字节</p>
 * @method void setDescription(string $Description) 设置<p>数据密钥 的描述，最大100字节</p>
 * @method string getKeyId() 获取<p>当导入密文数据密钥时，无需传入根密钥,如果传入会校验此KeyId是否和密文中一致。<br>当导入明文数据密钥，KeyId 不能为空，会根据指定的根密钥加密数据密钥。</p>
 * @method void setKeyId(string $KeyId) 设置<p>当导入密文数据密钥时，无需传入根密钥,如果传入会校验此KeyId是否和密文中一致。<br>当导入明文数据密钥，KeyId 不能为空，会根据指定的根密钥加密数据密钥。</p>
 * @method string getHsmClusterId() 获取<p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。HsmClusterId可通过查询 HSM 集群列表接口获取或在控制台查看</p>
 * @method void setHsmClusterId(string $HsmClusterId) 设置<p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。HsmClusterId可通过查询 HSM 集群列表接口获取或在控制台查看</p>
 * @method array getTags() 获取<p>标签列表</p>
 * @method void setTags(array $Tags) 设置<p>标签列表</p>
 */
class ImportDataKeyRequest extends AbstractModel
{
    /**
     * @var string <p>数据密钥的名称</p>
     */
    public $DataKeyName;

    /**
     * @var string <p>如果导入的是明文数据密钥，则是base64 转换后的明文数据密钥，  如果导入的是密文数据密钥，则是由KMS GenerateDataKey接口生成的密文数据密钥。</p>
     */
    public $ImportKeyMaterial;

    /**
     * @var integer <p>1:密文导入(由KMS接口生成的密文数据密钥)，2:明文导入。</p>
     */
    public $ImportType;

    /**
     * @var string <p>数据密钥 的描述，最大100字节</p>
     */
    public $Description;

    /**
     * @var string <p>当导入密文数据密钥时，无需传入根密钥,如果传入会校验此KeyId是否和密文中一致。<br>当导入明文数据密钥，KeyId 不能为空，会根据指定的根密钥加密数据密钥。</p>
     */
    public $KeyId;

    /**
     * @var string <p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。HsmClusterId可通过查询 HSM 集群列表接口获取或在控制台查看</p>
     */
    public $HsmClusterId;

    /**
     * @var array <p>标签列表</p>
     */
    public $Tags;

    /**
     * @param string $DataKeyName <p>数据密钥的名称</p>
     * @param string $ImportKeyMaterial <p>如果导入的是明文数据密钥，则是base64 转换后的明文数据密钥，  如果导入的是密文数据密钥，则是由KMS GenerateDataKey接口生成的密文数据密钥。</p>
     * @param integer $ImportType <p>1:密文导入(由KMS接口生成的密文数据密钥)，2:明文导入。</p>
     * @param string $Description <p>数据密钥 的描述，最大100字节</p>
     * @param string $KeyId <p>当导入密文数据密钥时，无需传入根密钥,如果传入会校验此KeyId是否和密文中一致。<br>当导入明文数据密钥，KeyId 不能为空，会根据指定的根密钥加密数据密钥。</p>
     * @param string $HsmClusterId <p>KMS 独享版对应的 HSM 集群 ID。如果指定HsmClusterId，表明根密钥在此集群里，会校验KeyId是否和HsmClusterId对应。HsmClusterId可通过查询 HSM 集群列表接口获取或在控制台查看</p>
     * @param array $Tags <p>标签列表</p>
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
        if (array_key_exists("DataKeyName",$param) and $param["DataKeyName"] !== null) {
            $this->DataKeyName = $param["DataKeyName"];
        }

        if (array_key_exists("ImportKeyMaterial",$param) and $param["ImportKeyMaterial"] !== null) {
            $this->ImportKeyMaterial = $param["ImportKeyMaterial"];
        }

        if (array_key_exists("ImportType",$param) and $param["ImportType"] !== null) {
            $this->ImportType = $param["ImportType"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }

        if (array_key_exists("HsmClusterId",$param) and $param["HsmClusterId"] !== null) {
            $this->HsmClusterId = $param["HsmClusterId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
