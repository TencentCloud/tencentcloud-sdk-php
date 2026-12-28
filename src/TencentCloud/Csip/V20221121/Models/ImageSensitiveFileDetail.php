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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 镜像敏感文件信息详情
 *
 * @method integer getId() 获取<p>镜像Id</p>
 * @method void setId(integer $Id) 设置<p>镜像Id</p>
 * @method string getFilePath() 获取<p>敏感文件路径</p>
 * @method void setFilePath(string $FilePath) 设置<p>敏感文件路径</p>
 * @method string getFileName() 获取<p>敏感文件名</p>
 * @method void setFileName(string $FileName) 设置<p>敏感文件名</p>
 * @method string getFileMd5() 获取<p>敏感文件md5</p>
 * @method void setFileMd5(string $FileMd5) 设置<p>敏感文件md5</p>
 * @method string getLayerId() 获取<p>镜像层Id</p>
 * @method void setLayerId(string $LayerId) 设置<p>镜像层Id</p>
 * @method array getCategory() 获取<p>命中规则分类</p>
 * @method void setCategory(array $Category) 设置<p>命中规则分类</p>
 * @method string getLevel() 获取<p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
 * @method void setLevel(string $Level) 设置<p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
 * @method string getFirstFoundTime() 获取<p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setFirstFoundTime(string $FirstFoundTime) 设置<p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method string getLatestFoundTime() 获取<p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setLatestFoundTime(string $LatestFoundTime) 设置<p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method array getMatchDetails() 获取<p>敏感文件命中详情</p>
 * @method void setMatchDetails(array $MatchDetails) 设置<p>敏感文件命中详情</p>
 * @method string getSecretFileAggId() 获取<p>敏感文件聚合id</p>
 * @method void setSecretFileAggId(string $SecretFileAggId) 设置<p>敏感文件聚合id</p>
 * @method integer getAffectedRegistryImageCount() 获取<p>影响仓库镜像数</p>
 * @method void setAffectedRegistryImageCount(integer $AffectedRegistryImageCount) 设置<p>影响仓库镜像数</p>
 * @method integer getAffectedCICDImageCount() 获取<p>影响CICD镜像数</p>
 * @method void setAffectedCICDImageCount(integer $AffectedCICDImageCount) 设置<p>影响CICD镜像数</p>
 */
class ImageSensitiveFileDetail extends AbstractModel
{
    /**
     * @var integer <p>镜像Id</p>
     */
    public $Id;

    /**
     * @var string <p>敏感文件路径</p>
     */
    public $FilePath;

    /**
     * @var string <p>敏感文件名</p>
     */
    public $FileName;

    /**
     * @var string <p>敏感文件md5</p>
     */
    public $FileMd5;

    /**
     * @var string <p>镜像层Id</p>
     */
    public $LayerId;

    /**
     * @var array <p>命中规则分类</p>
     */
    public $Category;

    /**
     * @var string <p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
     */
    public $Level;

    /**
     * @var string <p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $FirstFoundTime;

    /**
     * @var string <p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $LatestFoundTime;

    /**
     * @var array <p>敏感文件命中详情</p>
     */
    public $MatchDetails;

    /**
     * @var string <p>敏感文件聚合id</p>
     */
    public $SecretFileAggId;

    /**
     * @var integer <p>影响仓库镜像数</p>
     */
    public $AffectedRegistryImageCount;

    /**
     * @var integer <p>影响CICD镜像数</p>
     */
    public $AffectedCICDImageCount;

    /**
     * @param integer $Id <p>镜像Id</p>
     * @param string $FilePath <p>敏感文件路径</p>
     * @param string $FileName <p>敏感文件名</p>
     * @param string $FileMd5 <p>敏感文件md5</p>
     * @param string $LayerId <p>镜像层Id</p>
     * @param array $Category <p>命中规则分类</p>
     * @param string $Level <p>风险级别</p><p>枚举值：</p><ul><li>1： 低风险</li><li>2： 中分线</li><li>3： 高风险</li><li>4： 严重风险</li></ul>
     * @param string $FirstFoundTime <p>首次发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param string $LatestFoundTime <p>最近发现时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param array $MatchDetails <p>敏感文件命中详情</p>
     * @param string $SecretFileAggId <p>敏感文件聚合id</p>
     * @param integer $AffectedRegistryImageCount <p>影响仓库镜像数</p>
     * @param integer $AffectedCICDImageCount <p>影响CICD镜像数</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("FilePath",$param) and $param["FilePath"] !== null) {
            $this->FilePath = $param["FilePath"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("FileMd5",$param) and $param["FileMd5"] !== null) {
            $this->FileMd5 = $param["FileMd5"];
        }

        if (array_key_exists("LayerId",$param) and $param["LayerId"] !== null) {
            $this->LayerId = $param["LayerId"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("FirstFoundTime",$param) and $param["FirstFoundTime"] !== null) {
            $this->FirstFoundTime = $param["FirstFoundTime"];
        }

        if (array_key_exists("LatestFoundTime",$param) and $param["LatestFoundTime"] !== null) {
            $this->LatestFoundTime = $param["LatestFoundTime"];
        }

        if (array_key_exists("MatchDetails",$param) and $param["MatchDetails"] !== null) {
            $this->MatchDetails = [];
            foreach ($param["MatchDetails"] as $key => $value){
                $obj = new ImageSensitiveFileMatchDetail();
                $obj->deserialize($value);
                array_push($this->MatchDetails, $obj);
            }
        }

        if (array_key_exists("SecretFileAggId",$param) and $param["SecretFileAggId"] !== null) {
            $this->SecretFileAggId = $param["SecretFileAggId"];
        }

        if (array_key_exists("AffectedRegistryImageCount",$param) and $param["AffectedRegistryImageCount"] !== null) {
            $this->AffectedRegistryImageCount = $param["AffectedRegistryImageCount"];
        }

        if (array_key_exists("AffectedCICDImageCount",$param) and $param["AffectedCICDImageCount"] !== null) {
            $this->AffectedCICDImageCount = $param["AffectedCICDImageCount"];
        }
    }
}
